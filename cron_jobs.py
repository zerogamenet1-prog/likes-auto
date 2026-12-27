import contextlib
import json
import os
import time
from datetime import datetime
from pathlib import Path

from db import (
    DB_PATH,
    add_cron_log,
    add_log,
    get_order,
    get_provider,
    get_service,
    init_db,
    pending_send_orders,
    active_status_orders,
    refund_order,
    save_provider_balance,
    update_order,
    update_service_api,
)
from smm_api import action

SHOP_REBUILD_HOURS = 24
_DISPATCH_LOCK_PATH = DB_PATH.parent / ".la-py-dispatch.lock"
_LEDGER_PATH = DB_PATH.parent / ".la-dispatch-ledger.json"


@contextlib.contextmanager
def _dispatch_lock():
    """Cross-process exclusive lock so 2 Nginx Unit workers can never dispatch concurrently."""
    _DISPATCH_LOCK_PATH.parent.mkdir(parents=True, exist_ok=True)
    fh = open(_DISPATCH_LOCK_PATH, "a+")
    try:
        try:
            import fcntl
            fcntl.flock(fh.fileno(), fcntl.LOCK_EX)
        except Exception:
            pass
        yield
    finally:
        try:
            import fcntl
            fcntl.flock(fh.fileno(), fcntl.LOCK_UN)
        except Exception:
            pass
        fh.close()


def _load_ledger() -> dict:
    try:
        if _LEDGER_PATH.is_file():
            data = json.loads(_LEDGER_PATH.read_text(encoding="utf-8", errors="ignore"))
            if isinstance(data, dict):
                return data
    except Exception:
        pass
    return {}


def _save_ledger(ledger: dict) -> None:
    try:
        # Keep latest 500 entries so ledger stays tiny & fast
        if len(ledger) > 500:
            items = sorted(ledger.items(), key=lambda kv: int((kv[1] or {}).get("ts") or 0))
            ledger = dict(items[-500:])
        tmp = _LEDGER_PATH.with_suffix(".tmp")
        tmp.write_text(json.dumps(ledger, ensure_ascii=False), encoding="utf-8")
        tmp.replace(_LEDGER_PATH)
    except Exception:
        pass


def resolve_fallback_service(order, original_svc, provider):
    """
    Finds and dispatches to the closest available service on the provider with a similar price rate
    when the mapped service ID is invalid or rejected ('Incorrect service ID').
    """
    try:
        from db import connect
        con = connect()
        target_rate = float(original_svc.get("rate") or 0)
        target_platform = (original_svc.get("platform") or "").strip().lower()
        target_name = (original_svc.get("name") or "").strip().lower()
        qty = int(order.get("quantity") or 0)
        
        keywords = []
        for kw in ["likes", "views", "followers", "subscribers", "comments", "shares", "reposts", "members", "hours"]:
            if kw in target_name:
                keywords.append(kw)
        
        # Subtype exclusions: if original service was NOT auto/comment/live/story/save/share, don't match those
        subtypes = ["auto", "comment", "live", "story", "save", "share", "repost"]
        exclude_subtypes = [st for st in subtypes if st not in target_name]
        
        candidates = con.execute("""
            SELECT id, name, platform, rate, cost_rate, api_service, min_qty, max_qty
            FROM services
            WHERE provider_id = ? 
              AND LOWER(platform) = ?
              AND api_service IS NOT NULL 
              AND api_service != ''
              AND api_service != ?
              AND status = 'active'
        """, (provider["id"], target_platform, str(original_svc.get("api_service") or ""))).fetchall()
        con.close()
        
        matched = []
        for c in candidates:
            c_dict = dict(c)
            c_name = c_dict["name"].lower()
            if keywords and not any(kw in c_name for kw in keywords):
                continue
            if any(ex in c_name for ex in exclude_subtypes):
                continue
            if ("brazil" in c_name or "russia" in c_name or "ukraine" in c_name or "turkey" in c_name or "indonesia" in c_name or "india" in c_name) and not any(country in target_name for country in ["brazil", "russia", "ukraine", "turkey", "indonesia", "india"]):
                continue
            if c_dict.get("min_qty") and qty < int(c_dict["min_qty"]):
                continue
            if c_dict.get("max_qty") and qty > int(c_dict["max_qty"]):
                continue
                
            diff = abs(float(c_dict["rate"] or 0) - target_rate)
            matched.append((diff, c_dict))
            
        matched.sort(key=lambda x: x[0])
        
        for _, candidate in matched[:8]:
            cand_api_id = str(candidate["api_service"])
            test_payload = {
                "key": provider["api_key"],
                "action": "add",
                "service": cand_api_id,
                "quantity": qty,
            }
            if order.get("link"):
                test_payload["link"] = order["link"]
            if order.get("comments"):
                test_payload["comments"] = order["comments"]
                
            res = action(provider["api_url"], test_payload, timeout=20)
            if isinstance(res, dict) and res.get("order"):
                update_service_api(original_svc["id"], cand_api_id, candidate.get("cost_rate"))
                add_log(f"สลับบริการอัตโนมัติสำหรับบริการ #{original_svc['id']} ไปใช้ Provider Service #{cand_api_id} ({candidate['name']})", "-")
                return res.get("order"), cand_api_id, candidate
            # Continue trying next candidates instead of aborting
    except Exception as exc:
        pass
    return None, None, None


def send_order_row(order):
    if not order:
        return False, "no_order"
    oid = order.get("id")
    if not oid:
        return False, "no_order_id"
    oid_key = str(oid)

    # Fast-check if already sent or in-flight
    curr_api = str(order.get("api_orderid") or "").strip()
    if curr_api and curr_api not in ("-", "") and not curr_api.startswith("SENDING"):
        return False, f"already_sent_api_{curr_api}"

    with _dispatch_lock():
        now_ts = int(time.time())
        ledger = _load_ledger()
        led = ledger.get(oid_key)
        if isinstance(led, dict):
            led_api = str(led.get("api_orderid") or "").strip()
            led_st = str(led.get("status") or "")
            led_ts = int(led.get("ts") or 0)
            if led_api and not led_api.startswith("SENDING") and led_api not in ("-", "TIMEOUT"):
                update_order(oid, api_orderid=led_api, status="processing", api_status="Pending", api_error="-")
                return True, led_api
            if led_st == "SENDING" and (now_ts - led_ts) < 300:
                return False, "already_in_flight_ledger"

        # 1. Atomic Timestamped Claim Token (100% immune to UTC vs UTC+7 timezone bugs!)
        claim_token = f"SENDING:{now_ts}"
        try:
            from db import connect
            con = connect()
            cur = con.execute(
                "UPDATE orders SET api_orderid = ?, api_status = 'Pending' WHERE id = ? AND (api_orderid IS NULL OR api_orderid = '' OR api_orderid = '-')",
                (claim_token, oid),
            )
            con.commit()
            claimed = (cur.rowcount == 1)
            con.close()
            if not claimed:
                return False, "already_claimed_or_sent"
        except Exception as exc:
            return False, f"lock_claim_failed: {exc}"

        svc = get_service(order.get("service_id")) if order.get("service_id") else None
        pid = (svc or {}).get("provider_id") or order.get("provider_id")
        if not pid or not svc:
            update_order(oid, api_orderid=None, api_error="no_service", status="pending")
            return False, "no_service"
        provider = get_provider(pid)
        if not provider:
            update_order(oid, api_orderid=None, api_error="no_provider", status="pending")
            return False, "no_provider"

        # 2. Timezone-proof 10-minute Duplicate Guard (via immutable ledger epoch ts)
        link_str = str(order.get("link") or "").strip()
        qty_int = int(order.get("quantity") or 0)
        svc_id_int = int(svc.get("id") or 0)
        for k_oid, k_ent in ledger.items():
            if k_oid == oid_key or not isinstance(k_ent, dict):
                continue
            k_api = str(k_ent.get("api_orderid") or "").strip()
            k_ts = int(k_ent.get("ts") or 0)
            if (
                k_api
                and not k_api.startswith("SENDING")
                and k_api not in ("-", "TIMEOUT")
                and (now_ts - k_ts) <= 600
                and int(k_ent.get("service_id") or 0) == svc_id_int
                and int(k_ent.get("qty") or 0) == qty_int
                and str(k_ent.get("link") or "").strip() == link_str
            ):
                update_order(
                    oid,
                    api_orderid=k_api,
                    status="processing",
                    api_status="Pending",
                    api_error=f"duplicate_prevented_linked_to_order_{k_oid}",
                )
                ledger[oid_key] = {"api_orderid": k_api, "status": "processing", "service_id": svc_id_int, "qty": qty_int, "link": link_str, "ts": now_ts}
                _save_ledger(ledger)
                return True, k_api

        # Record in-flight in ledger BEFORE calling provider API
        ledger[oid_key] = {"api_orderid": "", "status": "SENDING", "service_id": svc_id_int, "qty": qty_int, "link": link_str, "ts": now_ts}
        _save_ledger(ledger)

        api_svc_id = svc.get("api_service")
        payload = {
            "key": provider["api_key"],
            "action": "add",
            "service": api_svc_id,
            "quantity": qty_int,
        }
        if link_str:
            payload["link"] = link_str
        if order.get("comments"):
            payload["comments"] = order["comments"]

        result = None
        if api_svc_id:
            result = action(provider["api_url"], payload)

        api_oid = None
        if isinstance(result, dict):
            api_oid = result.get("order")
        if api_oid:
            ledger[oid_key] = {"api_orderid": str(api_oid), "status": "processing", "service_id": svc_id_int, "qty": qty_int, "link": link_str, "ts": int(time.time())}
            _save_ledger(ledger)
            update_order(oid, api_orderid=str(api_oid), status="processing", api_status="Pending", api_error="-")
            return True, str(api_oid)

        # Auto-Fallback: If Incorrect service ID or missing service ID, find closest active service with similar rate
        err_str = str(result.get("error") if isinstance(result, dict) else result or "")
        if "Incorrect service ID" in err_str or not api_svc_id:
            fallback_oid, fallback_sid, cand = resolve_fallback_service(order, svc, provider)
            if fallback_oid:
                ledger[oid_key] = {"api_orderid": str(fallback_oid), "status": "processing", "service_id": svc_id_int, "qty": qty_int, "link": link_str, "ts": int(time.time())}
                _save_ledger(ledger)
                update_order(oid, api_orderid=str(fallback_oid), status="processing", api_status="Pending", api_error="-")
                return True, str(fallback_oid)
            elif fallback_sid:
                payload["service"] = fallback_sid
                retry_res = action(provider["api_url"], payload)
                if isinstance(retry_res, dict) and retry_res.get("order"):
                    r_oid = str(retry_res["order"])
                    ledger[oid_key] = {"api_orderid": r_oid, "status": "processing", "service_id": svc_id_int, "qty": qty_int, "link": link_str, "ts": int(time.time())}
                    _save_ledger(ledger)
                    update_order(oid, api_orderid=r_oid, status="processing", api_status="Pending", api_error="-")
                    return True, r_oid

        # Failed cleanly without creating a provider order -> check if permanent rejection
        err_low = err_str.lower()
        permanent_markers = (
            "missing username",
            "missing link",
            "incorrect link",
            "invalid link",
            "bad link",
            "incorrect service id",
            "quantity less than minimal",
            "quantity more than maximal",
            "not enough funds",
            "active order with this link",
            "disabled",
            "incorrect order",
            "invalid quantity",
            "new order",
            "multiple orders",
        )
        is_permanent = any(m in err_low for m in permanent_markers)
        if is_permanent:
            ledger[oid_key] = {
                "api_orderid": "-",
                "status": "canceled",
                "service_id": svc_id_int,
                "qty": qty_int,
                "link": link_str,
                "ts": int(time.time()),
            }
            _save_ledger(ledger)
            update_order(oid, api_orderid=None, api_error=str(result)[:400], status="canceled", api_status="Canceled")
            try:
                refund_order(oid)
            except Exception:
                pass
            return False, "auto_canceled_refunded: " + str(result)[:300]

        ledger.pop(oid_key, None)
        _save_ledger(ledger)
        update_order(oid, api_orderid=None, api_error=str(result)[:400], status="pending")
        return False, str(result)[:400]


def send_orders():
    # Auto-recover any order stuck in 'SENDING:<epoch>' for > 5 real minutes (100% timezone-safe!)
    with _dispatch_lock():
        try:
            from db import connect
            now_ts = int(time.time())
            con = connect()
            stuck = con.execute(
                "SELECT id, api_orderid FROM orders WHERE api_orderid LIKE 'SENDING%'"
            ).fetchall()
            for r in stuck:
                tok = str(r["api_orderid"] or "")
                parts = tok.split(":", 1)
                ts = int(parts[1]) if len(parts) == 2 and parts[1].isdigit() else 0
                if ts == 0 or (now_ts - ts) >= 300:
                    con.execute(
                        "UPDATE orders SET api_orderid = NULL, api_error = 'sending_timeout_recovered' WHERE id = ? AND api_orderid = ?",
                        (r["id"], tok),
                    )
            con.commit()
            con.close()
        except Exception:
            pass

    sent = 0
    errors = 0
    for order in pending_send_orders():
        ok, _msg = send_order_row(order)
        if ok:
            sent += 1
        else:
            errors += 1
    return sent, errors


def send_one_order(oid):
    order = get_order(oid)
    if not order:
        return False, "ไม่พบออเดอร์"
    curr_api = str(order.get("api_orderid") or "").strip()
    if curr_api and curr_api not in ("-", "", "SENDING"):
        return False, f"มีรหัส API แล้ว ({curr_api}) ให้กดดึงสถานะ"
    return send_order_row(order)


def sync_order_status(order):
    if not order:
        return False, "ไม่พบออเดอร์"
    pid = order.get("provider_id")
    if not pid:
        svc = get_service(order.get("service_id")) if order.get("service_id") else None
        pid = (svc or {}).get("provider_id")
    provider = get_provider(pid) if pid else None
    if not provider or not order.get("api_orderid"):
        return False, "ยังไม่มีรหัส API หรือผู้ให้บริการ"
    result = action(provider["api_url"], {
        "key": provider["api_key"],
        "action": "status",
        "order": order["api_orderid"],
    })
    if not isinstance(result, dict) or result.get("error"):
        err = ""
        if isinstance(result, dict):
            err = str(result.get("error") or "")
        else:
            err = str(result or "")
        return False, err or "ดึงสถานะไม่สำเร็จ"
    statu = str(result.get("status") or "").replace(" ", "").lower()
    start = result.get("start_count") or 0
    remains = result.get("remains") or 0
    mapped = "processing"
    if statu in ("completed", "complete", "success"):
        mapped = "completed"
        remains = 0
    elif statu in ("partial",):
        mapped = "partial"
    elif statu in ("canceled", "cancelled", "refunded"):
        mapped = "canceled"
    elif statu in ("pending",):
        mapped = "pending"
    elif statu in ("inprogress", "in progress", "processing"):
        mapped = "processing"
    update_order(order["id"], status=mapped, api_status=str(result.get("status") or ""), start_count=str(start), remains=str(remains), api_error="-")
    if mapped == "canceled":
        refund_order(order["id"])
        try:
            from db import cull_unreliable_services
            cull_unreliable_services(flush=True)
        except Exception:
            pass
    elif mapped == "partial":
        try:
            qty = float(order.get("quantity") or 0)
            rem = float(remains or 0)
            charge = float(order.get("charge") or 0)
            if qty > 0 and rem > 0:
                refund_order(order["id"], round(charge * rem / qty, 2))
        except Exception:
            pass
        try:
            from db import cull_unreliable_services
            cull_unreliable_services(flush=True)
        except Exception:
            pass
    return True, mapped


def check_one_order(oid):
    return sync_order_status(get_order(oid))


def check_statuses(limit=100):
    """
    High-Speed Batch Status Sync with SMM Provider API (JustAnotherPanel).
    Queries up to 100 orders in a single HTTP request in <0.5s.
    Syncs status, start_count, remains, and processes auto-refunds for canceled/partial orders.
    """
    from db import connect, get_provider, refund_order, update_order
    con = connect()
    rows = con.execute("""
        SELECT o.id, o.api_orderid, o.client, o.charge, o.quantity, o.status, o.refunded,
               COALESCE(s.provider_id, o.provider_id, 1) as pid
        FROM orders o
        LEFT JOIN services s ON s.id = o.service_id
        WHERE IFNULL(o.api_orderid, '') != '' 
          AND o.api_orderid != '-'
          AND (
            o.status IN ('processing', 'pending', 'inprogress', 'partial')
            OR (o.status = 'completed' AND (o.remains IS NULL OR o.remains = '' OR o.remains > 0))
            OR o.id IN (SELECT id FROM orders WHERE IFNULL(api_orderid, '') != '' ORDER BY id DESC LIMIT 50)
          )
        ORDER BY o.id DESC
        LIMIT ?
    """, (limit,)).fetchall()
    con.close()

    if not rows:
        return 0

    by_provider = {}
    for r in rows:
        item = dict(r)
        pid = item.get("pid") or 1
        by_provider.setdefault(pid, []).append(item)

    updated_count = 0
    for pid, p_orders in by_provider.items():
        provider = get_provider(pid)
        if not provider or not provider.get("api_url") or not provider.get("api_key"):
            continue

        for i in range(0, len(p_orders), 100):
            chunk = p_orders[i:i + 100]
            api_map = {str(o["api_orderid"]).strip(): o for o in chunk if str(o.get("api_orderid") or "").strip() not in ("", "-")}
            if not api_map:
                continue

            batch_res = action(provider["api_url"], {
                "key": provider["api_key"],
                "action": "status",
                "orders": ",".join(api_map.keys()),
            }, timeout=25)

            if not isinstance(batch_res, dict) or batch_res.get("error"):
                # Fallback to single sync if batch unsupported
                for _, order in api_map.items():
                    ok, _ = sync_order_status(order)
                    if ok:
                        updated_count += 1
                continue

            for api_id, st_info in batch_res.items():
                if not isinstance(st_info, dict) or not st_info.get("status"):
                    continue

                order = api_map.get(str(api_id))
                if not order:
                    continue

                st_raw = str(st_info.get("status") or "").strip().lower()
                start = str(st_info.get("start_count") or 0)
                remains = str(st_info.get("remains") or 0)

                mapped = "processing"
                if st_raw in ("completed", "complete", "success"):
                    mapped = "completed"
                    remains = "0"
                elif st_raw in ("partial",):
                    mapped = "partial"
                elif st_raw in ("canceled", "cancelled", "refunded"):
                    mapped = "canceled"
                elif st_raw in ("pending",):
                    mapped = "pending"
                elif st_raw in ("inprogress", "in progress", "processing"):
                    mapped = "processing"

                update_order(
                    order["id"],
                    status=mapped,
                    api_status=str(st_info.get("status") or ""),
                    start_count=start,
                    remains=remains,
                    api_error="-"
                )
                updated_count += 1

                if mapped in ("canceled", "partial") and not order.get("refunded"):
                    try:
                        charge = float(order.get("charge") or 0)
                        qty = float(order.get("quantity") or 0)
                        rem = float(remains or 0)
                        if mapped == "canceled":
                            refund_order(order["id"], charge)
                        elif mapped == "partial" and qty > 0 and rem > 0:
                            refund_order(order["id"], round(charge * rem / qty, 2))
                    except Exception:
                        pass

    if updated_count > 0:
        try:
            from db_backup import schedule_backup
            schedule_backup("batch_sync_orders")
        except Exception:
            pass

    return updated_count


def refresh_balances():
    from db import list_providers
    n = 0
    for p in list_providers():
        full = get_provider(p["id"])
        result = action(full["api_url"], {"key": full["api_key"], "action": "balance"})
        if isinstance(result, dict) and "balance" in result:
            save_provider_balance(p["id"], result.get("balance"), result.get("currency") or "")
            n += 1
    return n


def _parse_ts(value):
    text = str(value or "").strip()
    for fmt in ("%Y-%m-%d %H:%M:%S", "%Y-%m-%d %H:%M"):
        try:
            return datetime.strptime(text, fmt)
        except ValueError:
            continue
    return None


def shop_rebuild_due(hours=SHOP_REBUILD_HOURS):
    from db import connect, get_settings, shop_manual_locked
    # Admin emptied/customized shop — do not auto-rebuild from API
    if shop_manual_locked():
        return False
    # Large curated shops (full catalog import) — sync prices only, never cull via pick_best
    con = connect()
    n = con.execute("SELECT COUNT(*) FROM services WHERE status='active'").fetchone()[0]
    con.close()
    if int(n or 0) >= 400:
        return False
    last = _parse_ts(get_settings().get("shop_rebuild_at"))
    if not last:
        return True
    if (datetime.now() - last).total_seconds() >= hours * 3600:
        return True
    return int(n or 0) == 0


def catalog_sync_due(hours=12):
    from db import get_settings
    last = _parse_ts(get_settings().get("catalog_synced_at"))
    if not last:
        return True
    return (datetime.now() - last).total_seconds() >= hours * 3600


def refresh_catalogs(force=False, force_shop=False):
    from db import get_settings, list_providers, replace_provider_catalog, save_settings, sync_listed_from_catalog, shop_manual_locked
    from db import now as db_now
    from smm_api import normalize_services
    from catalog_pick import rebuild_best_shop
    try:
        if not force and not force_shop and not catalog_sync_due(hours=12):
            return 0
        providers = list_providers()
        if not providers:
            return 0
        last = 0
        try:
            last = int(get_settings().get("catalog_sync_pid") or 0)
        except (TypeError, ValueError):
            last = 0
        nxt = None
        for row in providers:
            if int(row["id"]) > last:
                nxt = row
                break
        if nxt is None:
            nxt = providers[0]
        full = get_provider(nxt["id"])
        if not full:
            return 0
        result = action(full["api_url"], {"key": full["api_key"], "action": "services"}, timeout=90)
        items, err = normalize_services(result)
        if err or not items:
            save_settings({"catalog_sync_pid": str(nxt["id"])})
            add_cron_log("catalog", "pid=%s fetch_fail %s" % (nxt["id"], (err or "empty")[:160]))
            # Do not rebuild/sync against a failed fetch — that culls the shop.
            return 0
        currency = (full.get("currency") or "USD").strip() or "USD"
        # Prefer currency from first service row when present
        for it in items:
            if isinstance(it, dict) and (it.get("currency") or it.get("Currency")):
                currency = str(it.get("currency") or it.get("Currency") or currency).strip() or currency
                break
        n_cat = replace_provider_catalog(nxt["id"], items, currency)
        if n_cat <= 0:
            add_cron_log("catalog", "pid=%s skip_empty_replace" % nxt["id"])
            return 0
        do_rebuild = (force_shop or shop_rebuild_due()) and not shop_manual_locked()
        if do_rebuild:
            stats = rebuild_best_shop(nxt["id"], fetch=False) or {}
            # Still align any remaining listed rows to live rates
            sync_stats = sync_listed_from_catalog(nxt["id"]) or {}
            save_settings({
                "catalog_sync_pid": str(nxt["id"]),
                "catalog_synced_at": db_now(),
                "shop_rebuild_at": db_now(),
                "shop_synced_at": db_now(),
            })
            add_cron_log("shop", "picked=%s added=%s updated=%s removed=%s cats=%s sync_active=%s sync_inactive=%s" % (
                stats.get("picked") or 0,
                stats.get("added") or 0,
                stats.get("updated") or 0,
                stats.get("removed") or 0,
                stats.get("cats") or 0,
                sync_stats.get("active") or 0,
                sync_stats.get("inactive") or 0,
            ))
        else:
            sync_stats = sync_listed_from_catalog(nxt["id"]) or {}
            save_settings({
                "catalog_sync_pid": str(nxt["id"]),
                "catalog_synced_at": db_now(),
                "shop_synced_at": db_now(),
            })
            add_cron_log(
                "sync",
                "pid=%s catalog=%s listed=%s active=%s inactive=%s dead=%s removed=%s" % (
                    nxt["id"],
                    sync_stats.get("catalog") or 0,
                    sync_stats.get("listed") or 0,
                    sync_stats.get("active") or 0,
                    sync_stats.get("inactive") or 0,
                    sync_stats.get("dead_marked") or 0,
                    sync_stats.get("removed") or 0,
                ),
            )
        return len(items)
    except Exception as exc:
        try:
            add_cron_log("catalog", "error " + str(exc)[:240])
        except Exception:
            pass
        return 0


def refresh_shop():
    return refresh_catalogs(force_shop=True)


def run_all():
    init_db()
    sent, err = send_orders()
    checked = check_statuses()
    bals = refresh_balances()
    from store import process_dripfeeds, process_subscriptions, process_tasks
    drips = process_dripfeeds()
    subs = process_subscriptions()
    tasks = process_tasks()
    catalog = refresh_catalogs()
    blog_n = 0
    try:
        from blog_content import publish_next_blog
        blog_n = publish_next_blog() or 0
    except Exception:
        blog_n = 0
    detail = "send=%s err=%s status=%s balance=%s drip=%s sub=%s task=%s catalog=%s blog=%s" % (
        sent, err, checked, bals, drips, subs, tasks, catalog, blog_n
    )
    add_cron_log("pull", detail)
    add_log("cron " + detail, "-")
    try:
        from db_backup import schedule_backup
        schedule_backup("cron")
    except Exception:
        pass
    return detail


if __name__ == "__main__":
    import sys
    if len(sys.argv) > 1 and sys.argv[1] == "shop":
        print("shop", refresh_shop())
    else:
        print(run_all())