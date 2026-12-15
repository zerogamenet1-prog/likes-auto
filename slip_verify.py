import hashlib
import io
import re
import sqlite3
from datetime import datetime, timedelta, timezone
from pathlib import Path

from db import ROOT, add_log, approve_payment, connect, get_settings, now
from pay import get_payment, infer_kind, method_row, normalize_promptpay, pay_target, promptpay_payload


TZ_BKK = timezone(timedelta(hours=7))
MIN_REF = 8
MAX_TRIES = 20
SLIP_BEFORE_PAY_SEC = 20 * 60
SLIP_AFTER_PAY_SEC = 48 * 60 * 60
FUTURE_SLACK_SEC = 8 * 60


def _num(value, default=0.0):
    try:
        return float(value)
    except (TypeError, ValueError):
        return default


def amounts_match(expected, actual):
    return abs(_num(expected) - _num(actual)) <= 0.009


def slip_api_ready(settings=None):
    s = settings or get_settings()
    return str(s.get("auto_approve_slip") or "1") != "0"


def parse_tlv(data):
    out = {}
    i = 0
    text = str(data or "")
    while i + 4 <= len(text):
        tag = text[i : i + 2]
        try:
            ln = int(text[i + 2 : i + 4])
        except ValueError:
            break
        val = text[i + 4 : i + 4 + ln]
        if len(val) != ln:
            break
        out[tag] = val
        i += 4 + ln
    return out


def payload_amount(text):
    blob = str(text or "")
    tlv = parse_tlv(blob)
    if "54" in tlv:
        return _num(tlv.get("54"))
    found = re.findall(r"54(\d{2})(\d+\.\d{2})", blob)
    for ln, amt in found:
        if int(ln) == len(amt):
            return _num(amt)
    return 0.0


def payload_ref(text):
    blob = str(text or "")
    extra = parse_tlv(parse_tlv(blob).get("62") or "")
    for key in ("05", "07", "01", "02"):
        val = (extra.get(key) or "").strip()
        if len(val) >= MIN_REF:
            return val
    m = re.search(r"[A-Z0-9]{18,}", blob)
    if m:
        return m.group(0)
    return ""


def strip_crc(text):
    blob = str(text or "").strip()
    idx = blob.rfind("6304")
    if idx >= 12:
        return blob[:idx]
    return blob


def emv_crc_ok(text):
    blob = str(text or "").strip()
    idx = blob.rfind("6304")
    if idx < 12 or idx + 8 != len(blob):
        return False
    from pay import crc16_ccitt

    try:
        return crc16_ccitt(blob[: idx + 4]).upper() == blob[-4:].upper()
    except Exception:
        return False


def our_receive_payload(pay, settings=None):
    settings = settings or get_settings()
    method = method_row(pay.get("method_id"), pay.get("method"))
    kind = infer_kind(pay.get("method"), pay.get("kind") or (method or {}).get("kind"))
    if kind != "promptpay":
        return ""
    target = pay_target(method or {"name": pay.get("method"), "kind": kind, "pay_to": ""}, settings)
    merchant = settings.get("pay_merchant") or settings.get("site_name") or "LIKES AUTO"
    return promptpay_payload(target, pay.get("amount"), merchant)


def is_our_receive_qr(text, ours):
    if not ours or not text:
        return False
    if str(text).strip() == str(ours).strip():
        return True
    return strip_crc(text) == strip_crc(ours)


def is_promptpay_presentment(text):
    blob = str(text or "")
    if "A000000677010112" in blob:
        return False
    return "A000000677010111" in blob


def is_transfer_slip_qr(text):
    blob = str(text or "").strip()
    if len(blob) < 24:
        return False
    if is_promptpay_presentment(blob):
        return False
    if is_slip_verify_qr(blob):
        return False
    if "A000000677010112" in blob:
        return True
    tlv = parse_tlv(blob)
    extra = parse_tlv(tlv.get("62") or "")
    if any(len((extra.get(key) or "").strip()) >= MIN_REF for key in ("05", "07", "01", "02")):
        return blob.startswith("000201")
    return False


def slip_verify_crc_ok(text):
    blob = str(text or "").strip()
    idx = blob.rfind("9104")
    if idx < 12 or idx + 8 != len(blob):
        return False
    from pay import crc16_ccitt

    try:
        return crc16_ccitt(blob[: idx + 4]).upper() == blob[-4:].upper()
    except Exception:
        return False


def parse_slip_verify_qr(text):
    """Parse BOT Slip-Verify Mini-QR (tag 00 + country + tag 91 CRC)."""
    blob = str(text or "").strip()
    if len(blob) < 28 or not blob.startswith("00"):
        return None
    if is_promptpay_presentment(blob) or blob.startswith("000201"):
        return None
    tlv = parse_tlv(blob)
    root = tlv.get("00") or ""
    if not root or "000001" not in root[:12]:
        return None
    if "91" not in tlv and "9104" not in blob[-10:]:
        return None
    inner = parse_tlv(root)
    bank = (inner.get("01") or "").strip()
    ref = (inner.get("02") or "").strip()
    if (inner.get("00") or "") != "000001" and not root.startswith("0006000001"):
        return None
    if (not ref or not bank) and root.startswith("0006000001"):
        # Fallback peel when lengths are off (common on KTB Mini-QR).
        rest = root[10:]
        if len(rest) >= 5 and rest[:2] == "01":
            try:
                blen = int(rest[2:4])
            except ValueError:
                blen = 0
            bank = bank or rest[4 : 4 + blen]
            rest = rest[4 + blen :]
            if len(rest) >= 4 and rest[:2] == "02":
                try:
                    rlen = int(rest[2:4])
                except ValueError:
                    rlen = 0
                ref = ref or rest[4 : 4 + rlen]
    # Banks sometimes eat country tag 5102 into the ref length field.
    if ref.endswith("5102"):
        ref = ref[:-4]
    elif "5102" in ref:
        ref = ref.split("5102", 1)[0]
    ref = ref.strip()
    if len(ref) < MIN_REF or len(bank) < 2:
        return None
    return {
        "sendingBank": bank,
        "transRef": ref,
        "payload": blob,
        "crc_ok": slip_verify_crc_ok(blob),
    }


def is_slip_verify_qr(text):
    return parse_slip_verify_qr(text) is not None


def _digits(value):
    return re.sub(r"\D", "", str(value or ""))


def our_account_ids(pay, settings=None):
    settings = settings or get_settings()
    method = method_row(pay.get("method_id"), pay.get("method")) or {}
    found = []
    sources = (
        pay_target(method, settings),
        settings.get("promptpay"),
        method.get("pay_to"),
        (pay or {}).get("pay_to"),
    )
    for src in sources:
        raw = _digits(src)
        if len(raw) < 9:
            continue
        for item in (raw, normalize_promptpay(src)):
            if item and item not in found:
                found.append(item)
        if raw.startswith("0") and len(raw) == 10:
            alt = "66" + raw[1:]
            if alt not in found:
                found.append(alt)
        if raw.startswith("66") and len(raw) == 11:
            alt = "0" + raw[2:]
            if alt not in found:
                found.append(alt)
    return found


def payload_destinations(text):
    found = []

    def walk(blob, depth=0):
        if depth > 4 or not blob:
            return
        tlv = parse_tlv(blob)
        if not tlv:
            return
        for tag, val in tlv.items():
            if tag in ("00", "51", "52", "53", "54", "58", "59", "60", "63", "91"):
                if tag == "00" and depth > 0:
                    continue
                if tag != "00":
                    continue
            digits = _digits(val)
            if "000000677010" in digits:
                continue
            if len(digits) in (10, 13) or (len(digits) == 11 and digits.startswith("66")):
                if digits not in found:
                    found.append(digits)
            if len(val) >= 8:
                walk(val, depth + 1)

    walk(str(text or ""))
    return found


def _receiver_visible(info):
    rec = ((info or {}).get("receiver") or {}).get("account") or {}
    out = []
    proxy = rec.get("proxy") or {}
    bank = rec.get("bank") or {}
    for item in (proxy.get("account"), bank.get("account"), info.get("receiver_id")):
        if item:
            out.append(str(item))
    return out


def _account_forms(our):
    forms = []
    raw = _digits(our)
    if not raw:
        return forms
    for item in (raw, normalize_promptpay(raw)):
        if item and item not in forms:
            forms.append(item)
    if raw.startswith("0") and len(raw) == 10:
        for item in ("66" + raw[1:], "0066" + raw[1:]):
            if item not in forms:
                forms.append(item)
    if raw.startswith("66") and len(raw) == 11:
        for item in ("0" + raw[2:], "00" + raw):
            if item not in forms:
                forms.append(item)
    if raw.startswith("0066") and len(raw) == 13:
        for item in ("0" + raw[4:], raw[2:]):
            if item not in forms:
                forms.append(item)
    return forms


def _mask_fits(mask, our):
    cleaned = re.sub(r"[^0-9xX*]", "", str(mask or ""))
    vis = _digits(cleaned)
    if len(vis) < 4:
        return False
    forms = _account_forms(our)
    if not forms:
        return False
    pat = "".join(r"\d" if ch in "xX*" else re.escape(ch) for ch in cleaned)
    try:
        rx = re.compile("^" + pat + "$")
    except re.error:
        rx = None
    for form in forms:
        if rx and rx.match(form):
            return True
        if rx and len(form) >= len(cleaned) and rx.match(form[-len(cleaned) :]):
            return True
        if len(vis) >= 6 and vis in form:
            return True
    lead = re.match(r"\d+", cleaned)
    tail = re.search(r"\d+$", cleaned)
    if lead and tail:
        a, b = lead.group(), tail.group()
        if a != b and len(a) + len(b) >= 4:
            for form in forms:
                hidden = len(form) - len(a) - len(b)
                if hidden >= 3 and form.startswith(a) and form.endswith(b):
                    return True
    return False


def ids_match(left, right):
    a, b = _digits(left), _digits(right)
    if len(a) < 9 or len(b) < 9:
        return False
    if a == b:
        return True
    return bool(set(_account_forms(a)).intersection(_account_forms(b)))


def receiver_verdict(info, pay, payload=""):
    ours = our_account_ids(pay)
    if not ours:
        return "unknown"
    cands = []
    for item in _receiver_visible(info):
        if str(item or "").strip():
            cands.append(str(item))
    blob = payload or (info or {}).get("payload") or ""
    if is_transfer_slip_qr(blob):
        cands.extend(payload_destinations(blob))
    if any(ids_match(cand, our) or _mask_fits(cand, our) for cand in cands for our in ours):
        return "match"
    for cand in cands:
        digits = _digits(cand)
        masked = bool(re.search(r"[xX*]", cand))
        if masked:
            continue
        if len(digits) in (10, 13) or (len(digits) == 11 and digits.startswith("66")):
            if not any(ids_match(digits, our) for our in ours):
                return "other"
    return "unknown"


def receiver_matches_us(info, pay, payload=""):
    return receiver_verdict(info, pay, payload) == "match"


def parse_slip_dt(value):
    text = str(value or "").strip()
    if not text:
        return None
    text = text.replace("Z", "+00:00")
    try:
        dt = datetime.fromisoformat(text)
        if dt.tzinfo is not None:
            dt = dt.astimezone(TZ_BKK).replace(tzinfo=None)
        return dt
    except ValueError:
        pass
    for fmt, size in (
        ("%Y-%m-%d %H:%M:%S", 19),
        ("%Y-%m-%d %H:%M", 16),
        ("%Y%m%d%H%M%S", 14),
        ("%d/%m/%Y %H:%M:%S", 19),
        ("%d/%m/%Y %H:%M", 16),
    ):
        try:
            return datetime.strptime(text[:size], fmt)
        except ValueError:
            continue
    return None


def slip_time_ok(info, pay):
    dt = parse_slip_dt((info or {}).get("date"))
    if not dt:
        return True
    created = parse_slip_dt(pay.get("created_at")) or datetime.now()
    now_dt = datetime.now()
    if dt > now_dt + timedelta(seconds=FUTURE_SLACK_SEC):
        return False
    if dt < created - timedelta(seconds=SLIP_BEFORE_PAY_SEC):
        return False
    if dt > created + timedelta(seconds=SLIP_AFTER_PAY_SEC):
        return False
    return True


def _slip_amount(info):
    amt = (info or {}).get("amount")
    if isinstance(amt, dict):
        return _num(amt.get("amount"))
    if (info or {}).get("amountInSlip") not in (None, ""):
        return _num(info.get("amountInSlip"))
    return _num(amt)


def normalize_bank_info(info, payload=""):
    info = dict(info or {})
    raw = info.get("rawSlip")
    if isinstance(raw, dict):
        merged = dict(raw)
        for key in ("transRef", "date", "amount", "receiver", "isDuplicate", "amountInSlip"):
            if info.get(key) not in (None, ""):
                merged[key] = info.get(key)
        info = merged
    trans = str(info.get("transRef") or info.get("ref") or info.get("trans_ref") or "").strip()
    recv = info.get("receiver") if isinstance(info.get("receiver"), dict) else {}
    if info.get("receiver_id") or info.get("receiver_name"):
        recv = {
            "account": {
                "name": {"th": info.get("receiver_name") or ""},
                "bank": {"account": info.get("receiver_id") or ""},
                "proxy": {"account": info.get("receiver_id") or ""},
            }
        }
    return {
        "transRef": trans,
        "date": info.get("date") or info.get("transDate") or "",
        "amount": info.get("amountInSlip") if info.get("amountInSlip") not in (None, "") else info.get("amount"),
        "receiver": recv,
        "payload": info.get("payload") or payload,
        "isDuplicate": bool(info.get("isDuplicate")),
        "receiver_id": info.get("receiver_id") or "",
        "verified": bool(info.get("verified")),
    }


def _ensure_tables(con):
    con.executescript(
        """
        CREATE TABLE IF NOT EXISTS slip_refs (
            trans_ref TEXT PRIMARY KEY,
            payment_id INTEGER,
            created_at TEXT
        );
        CREATE TABLE IF NOT EXISTS slip_hashes (
            sha256 TEXT PRIMARY KEY,
            payment_id INTEGER,
            created_at TEXT
        );
        CREATE TABLE IF NOT EXISTS slip_tries (
            id INTEGER PRIMARY KEY,
            payment_id INTEGER,
            created_at TEXT
        );
        """
    )


def too_many_tries(pid):
    con = connect()
    _ensure_tables(con)
    cutoff = (datetime.now() - timedelta(hours=1)).strftime("%Y-%m-%d %H:%M")
    n = con.execute(
        "SELECT COUNT(*) AS c FROM slip_tries WHERE payment_id=? AND created_at>=?",
        (int(pid), cutoff),
    ).fetchone()["c"]
    con.execute(
        "INSERT INTO slip_tries (payment_id, created_at) VALUES (?,?)",
        (int(pid), now()),
    )
    con.commit()
    con.close()
    return int(n or 0) >= MAX_TRIES


def trans_ref_used(trans_ref, pid=None):
    if not trans_ref:
        return False
    con = connect()
    _ensure_tables(con)
    row = con.execute("SELECT payment_id FROM slip_refs WHERE trans_ref=?", (trans_ref,)).fetchone()
    if row and (pid is None or int(row["payment_id"] or 0) != int(pid)):
        con.close()
        return True
    row = con.execute("SELECT id FROM payments WHERE trans_ref=? AND id!=?", (trans_ref, pid or 0)).fetchone()
    con.close()
    return bool(row)


def save_trans_ref(pid, trans_ref):
    ok, _code = claim_trans_ref(pid, trans_ref)
    return ok


def claim_trans_ref(pid, trans_ref):
    ref = str(trans_ref or "").strip()
    if len(ref) < MIN_REF:
        return False, "no_ref"
    con = connect()
    _ensure_tables(con)
    try:
        con.execute(
            "INSERT INTO slip_refs (trans_ref, payment_id, created_at) VALUES (?,?,?)",
            (ref, int(pid), now()),
        )
    except sqlite3.IntegrityError:
        row = con.execute("SELECT payment_id FROM slip_refs WHERE trans_ref=?", (ref,)).fetchone()
        con.close()
        if row and int(row["payment_id"] or 0) == int(pid):
            return True, None
        return False, "duplicate"
    con.execute("UPDATE payments SET trans_ref=? WHERE id=?", (ref, pid))
    con.commit()
    con.close()
    return True, None


def claim_image_hash(pid, raw):
    if not raw:
        return True, None
    digest = hashlib.sha256(raw).hexdigest()
    con = connect()
    _ensure_tables(con)
    row = con.execute("SELECT payment_id FROM slip_hashes WHERE sha256=?", (digest,)).fetchone()
    if row:
        owner = int(row["payment_id"] or 0)
        if owner == int(pid):
            con.close()
            return True, None
        other = con.execute("SELECT status FROM payments WHERE id=?", (owner,)).fetchone()
        if other and str(other["status"] or "") in ("paid", "pending"):
            con.close()
            return False, "duplicate"
        con.execute(
            "UPDATE slip_hashes SET payment_id=?, created_at=? WHERE sha256=?",
            (int(pid), now(), digest),
        )
        con.commit()
        con.close()
        return True, None
    con.execute(
        "INSERT INTO slip_hashes (sha256, payment_id, created_at) VALUES (?,?,?)",
        (digest, int(pid), now()),
    )
    con.commit()
    con.close()
    return True, None


def _credit(pid, trans_ref, source):
    ok, code = claim_trans_ref(pid, trans_ref)
    if not ok:
        return False, code or "duplicate"
    if not approve_payment(pid):
        return False, "approve"
    add_log("ตรวจสลิปในระบบ #%s %s %s" % (pid, source, trans_ref or "-"), "-")
    return True, "paid"


def credit_from_verified(pid, pay, info, source, payload=""):
    data = normalize_bank_info(info, payload)
    if data.get("isDuplicate"):
        return False, "duplicate"
    expected = _num(pay.get("amount"))
    bank_amt = _slip_amount(data)
    if not bank_amt or not amounts_match(expected, bank_amt):
        add_log("slip reject amount #%s" % pid, "-")
        return False, "amount"
    blob = data.get("payload") or payload
    verdict = receiver_verdict(data, pay, blob)
    if verdict == "other":
        add_log("slip reject receiver #%s" % pid, "-")
        return False, "receiver"
    trans_ref = str(data.get("transRef") or "").strip()
    if verdict == "unknown" and not (data.get("verified") and len(trans_ref) >= MIN_REF):
        add_log("slip reject receiver unclear #%s" % pid, "-")
        return False, "receiver_unclear"
    if not slip_time_ok(data, pay):
        add_log("slip reject time #%s" % pid, "-")
        return False, "stale"
    if len(trans_ref) < MIN_REF:
        add_log("slip reject no_ref #%s" % pid, "-")
        return False, "no_ref"
    return _credit(pid, trans_ref, source)


def _collect_qr(img, zbar_decode, texts):
    try:
        found = zbar_decode(img)
    except Exception:
        found = []
    for code in found or []:
        try:
            text = code.data.decode("utf-8", "replace").strip()
        except Exception:
            continue
        if text and text not in texts:
            texts.append(text)
    return bool(texts)


def _slip_views(im):
    from PIL import Image, ImageOps

    try:
        im = ImageOps.exif_transpose(im)
    except Exception:
        pass
    if im.mode == "RGBA":
        bg = Image.new("RGB", im.size, (255, 255, 255))
        bg.paste(im, mask=im.split()[-1])
        im = bg
    elif im.mode != "RGB":
        im = im.convert("RGB")
    if max(im.size) > 1600:
        im = im.copy()
        im.thumbnail((1400, 1400), Image.Resampling.LANCZOS)
    gray = ImageOps.autocontrast(im.convert("L"))
    w, h = im.size
    yield im
    yield gray
    # Top-right QR (Krungthai NEXT / GSB / some mobile banking slips)
    tr = im.crop((int(w * 0.52), 0, w, int(h * 0.50)))
    tr_g = gray.crop((int(w * 0.52), 0, w, int(h * 0.50)))
    yield tr
    yield tr_g
    yield tr_g.point(lambda p: 255 if p > 150 else 0)
    # Bottom-right QR (Bangkok Bank / KPlus / SCB / KMA / TTB)
    br = im.crop((int(w * 0.50), int(h * 0.50), w, h))
    br_g = gray.crop((int(w * 0.50), int(h * 0.50), w, h))
    yield br
    yield br_g
    yield br_g.point(lambda p: 255 if p > 150 else 0)
    # Full high-contrast binarized (strips holiday/wavy watermarks)
    yield gray.point(lambda p: 255 if p > 155 else 0)
    yield im.crop((int(w * 0.45), int(h * 0.62), w, h))


def _decode_qr_opencv(image_bytes, texts):
    try:
        import cv2
        import numpy as np
    except Exception:
        return
    try:
        arr = np.frombuffer(image_bytes, dtype=np.uint8)
        img = cv2.imdecode(arr, cv2.IMREAD_COLOR)
    except Exception:
        return
    if img is None:
        return
    det = cv2.QRCodeDetector()
    try:
        ok, decoded, _pts, _ = det.detectAndDecodeMulti(img)
    except Exception:
        ok, decoded = False, []
        try:
            data, _pts, _ = det.detectAndDecode(img)
            if data:
                ok, decoded = True, [data]
        except Exception:
            return
    if not ok:
        return
    for item in decoded or []:
        text = str(item or "").strip()
        if text and text not in texts:
            texts.append(text)


def _decode_qr_zxing(image_bytes, texts):
    """Ultra-fast lightweight QR decoder (zxing-cpp) — works natively on Visperhost without OpenCV/zbar."""
    try:
        import zxingcpp
        from PIL import Image
    except Exception:
        return
    try:
        im = Image.open(io.BytesIO(image_bytes))
    except Exception:
        return
    for img in _slip_views(im):
        try:
            results = zxingcpp.read_barcodes(img)
        except Exception:
            results = []
        for res in results or []:
            text = str(getattr(res, "text", "") or "").strip()
            if text and text not in texts:
                texts.append(text)
        if any(is_transfer_slip_qr(item) for item in texts):
            return


def decode_qr_texts(image_bytes):
    texts = []
    _decode_qr_zxing(image_bytes, texts)
    if any(is_transfer_slip_qr(item) for item in texts):
        return texts
    try:
        from PIL import Image
        from pyzbar.pyzbar import decode as zbar_decode
    except Exception:
        zbar_decode = None
        Image = None
    if zbar_decode and Image is not None:
        try:
            im = Image.open(io.BytesIO(image_bytes))
        except Exception:
            im = None
        if im is not None:
            for img in _slip_views(im):
                _collect_qr(img, zbar_decode, texts)
                if any(is_transfer_slip_qr(item) for item in texts):
                    return texts
    if not any(is_transfer_slip_qr(item) for item in texts):
        _decode_qr_opencv(image_bytes, texts)
    return texts


def credit_from_local_qr(pid, pay, qr_text):
    """Local EMV transfer-QR fallback: trust a CRC-valid payload amount/receiver."""
    text = str(qr_text or "").strip()
    if is_slip_verify_qr(text):
        return False, "need_ocr"
    if not is_transfer_slip_qr(text):
        return False, "not_slip"
    if text.rfind("6304") >= 12 and not emv_crc_ok(text):
        return False, "bad_qr"
    amt = payload_amount(text)
    if not amt or not amounts_match(pay.get("amount"), amt):
        return False, "amount"
    ref = payload_ref(text)
    if len(ref) < MIN_REF:
        return False, "no_ref"
    dests = payload_destinations(text)
    info = {
        "transRef": ref,
        "amount": amt,
        "payload": text,
        "date": "",
        "receiver": {
            "account": {
                "proxy": {"account": dests[0] if dests else ""},
                "bank": {"account": dests[0] if dests else ""},
            }
        },
        "receiver_id": dests[0] if dests else "",
        "verified": False,
    }
    if receiver_verdict(info, pay, text) != "match":
        return False, "receiver_unclear" if not dests else "receiver"
    return credit_from_verified(pid, pay, info, "local-qr", text)


_TESSERACT_READY = None


def _tessdata_dirs():
    import os

    found = []
    for key in ("TESSDATA_PREFIX",):
        val = (os.environ.get(key) or "").strip()
        if val:
            found.append(val)
    for candidate in (
        str(ROOT / "vendor" / "tesseract" / "tessdata"),
        "/usr/share/tesseract-ocr/5/tessdata",
        "/usr/share/tesseract-ocr/4.00/tessdata",
        "/usr/share/tessdata",
        r"C:\Program Files\Tesseract-OCR\tessdata",
    ):
        if Path(candidate).is_dir() and candidate not in found:
            found.append(candidate)
    return found


def _configure_tesseract():
    """Locate tesseract: vendored static binary (Render), apt, or Windows."""
    global _TESSERACT_READY
    if _TESSERACT_READY is not None:
        return _TESSERACT_READY
    try:
        import os
        import shutil
        import pytesseract
    except Exception:
        _TESSERACT_READY = False
        return False
    cmd = ""
    for candidate in (
        str(ROOT / "vendor" / "tesseract" / "tesseract"),
        shutil.which("tesseract") or "",
        r"C:\Program Files\Tesseract-OCR\tesseract.exe",
        r"C:\Program Files (x86)\Tesseract-OCR\tesseract.exe",
        "/usr/bin/tesseract",
        "/usr/local/bin/tesseract",
    ):
        if candidate and Path(candidate).is_file():
            cmd = candidate
            break
    if cmd:
        pytesseract.pytesseract.tesseract_cmd = cmd
        try:
            os.chmod(cmd, 0o755)
        except Exception:
            pass
    for d in _tessdata_dirs():
        os.environ["TESSDATA_PREFIX"] = d
        break
    try:
        pytesseract.get_tesseract_version()
        _TESSERACT_READY = True
    except Exception as ex:
        try:
            add_log("tesseract configure fail: %s" % ex, "-")
        except Exception:
            pass
        _TESSERACT_READY = False
    return _TESSERACT_READY


def tess_diag():
    """Runtime probe for Render / ops — binary, langs, sample OCR."""
    import os
    import shutil
    import subprocess

    info = {
        "ready": False,
        "cmd": "",
        "tessdata": _tessdata_dirs(),
        "env_prefix": (os.environ.get("TESSDATA_PREFIX") or ""),
        "version": "",
        "langs": "",
        "sample": "",
        "has_amount": False,
        "error": "",
    }
    try:
        info["ready"] = bool(_configure_tesseract())
        try:
            import pytesseract

            cand = getattr(pytesseract.pytesseract, "tesseract_cmd", None) or ""
            if cand and Path(cand).is_file():
                info["cmd"] = cand
            else:
                info["cmd"] = shutil.which("tesseract") or ""
                vendor = ROOT / "vendor" / "tesseract" / "tesseract"
                if vendor.is_file():
                    info["cmd"] = str(vendor)
        except Exception:
            info["cmd"] = shutil.which("tesseract") or ""
        if info["cmd"] and Path(info["cmd"]).is_file():
            try:
                info["version"] = subprocess.check_output(
                    [info["cmd"], "--version"], stderr=subprocess.STDOUT, timeout=15
                ).decode("utf-8", "replace")[:240]
                info["langs"] = subprocess.check_output(
                    [info["cmd"], "--list-langs"], stderr=subprocess.STDOUT, timeout=15
                ).decode("utf-8", "replace")[:240]
            except Exception as ex:
                info["error"] = "tess probe: %s" % ex
        # Prefer a real slip if present; else synthetic digits.
        sample_path = ROOT / "data" / "_live_slip_2.jpg"
        if sample_path.is_file():
            raw = sample_path.read_bytes()
        else:
            from PIL import Image, ImageDraw

            im = Image.new("RGB", (400, 120), (255, 255, 255))
            ImageDraw.Draw(im).text((20, 40), "1.04 XXXXXX6251", fill=(0, 0, 0))
            buf = io.BytesIO()
            im.save(buf, format="PNG")
            raw = buf.getvalue()
        text = ocr_slip_text(raw) or ""
        info["sample"] = text[:160]
        info["has_amount"] = _ocr_has_amount(text, 1.04)
        info["amounts"] = _ocr_amount_candidates(text)[:8]
        info["vendor"] = str(ROOT / "vendor" / "tesseract" / "tesseract")
    except Exception as ex:
        info["error"] = str(ex)[:200]
    return info


def _improve_thai_text(text):
    """Port of smart-slip-verifier OCRProcessor.fixThaiSpacing (keyword glue)."""
    if not text:
        return ""
    keyword_patterns = (
        ("จำนวนเงิน", r"จ\s*ํ?\s*า\s*น\s*ว\s*น\s*เ\s*ง\s*ิ\s*น"),
        ("จำนวน", r"จ\s*ํ?\s*า\s*น\s*ว\s*น"),
        ("โอนเงิน", r"โ\s*อ\s*น\s*เ\s*ง\s*ิ\s*น"),
        ("สำเร็จ", r"ส\s*ํ?\s*า\s*เ\s*ร\s*็\s*จ"),
        ("รหัสอ้างอิง", r"ร\s*ห\s*ั\s*ส\s*อ\s*้\s*า\s*ง\s*อ\s*ิ\s*ง"),
        ("บาท", r"บ\s*า\s*ท"),
        ("ไปยัง", r"ไ\s*ป\s*ย\s*ั\s*ง"),
        ("พร้อมเพย์", r"พ\s*ร\s*้\s*อ\s*ม\s*เ\s*พ\s*ย\s*์?"),
        ("จาก", r"จ\s*า\s*ก"),
    )
    lines = []
    for line in str(text).splitlines():
        if not line.strip():
            lines.append("")
            continue
        clean = re.sub(r"\s+", "", line)
        fixed = clean
        for word, pat in keyword_patterns:
            fixed = re.sub(pat.replace(r"\s*", ""), word, fixed, flags=re.I)
        fixed = re.sub(r"[|#%@©®™&+=\[\]{}]", "", fixed)
        fixed = re.sub(r"(\d)([ก-ฮ])", r"\1 \2", fixed)
        fixed = re.sub(r"([ก-ฮ])(\d)", r"\1 \2", fixed)
        lines.append(re.sub(r"\s+", " ", fixed).strip())
    return "\n".join(lines).strip()


def _ocr_run(im, lang, cfg):
    try:
        import pytesseract
        return (pytesseract.image_to_string(im, lang=lang, config=cfg) or "").strip()
    except Exception:
        return ""


def _ocr_cli(im, lang="eng", psm=6):
    """Direct tesseract CLI fallback when pytesseract returns empty on Linux."""
    import os
    import shutil
    import subprocess
    import tempfile

    cmd = shutil.which("tesseract") or ""
    if not cmd:
        return ""
    path = ""
    try:
        fd, path = tempfile.mkstemp(suffix=".png")
        os.close(fd)
        im.save(path, format="PNG")
        args = [cmd, path, "stdout", "-l", lang, "--psm", str(psm)]
        env = os.environ.copy()
        for d in _tessdata_dirs():
            env.setdefault("TESSDATA_PREFIX", d)
            break
        out = subprocess.check_output(args, stderr=subprocess.DEVNULL, timeout=25, env=env)
        return out.decode("utf-8", "replace").strip()
    except Exception:
        return ""
    finally:
        if path:
            try:
                os.unlink(path)
            except Exception:
                pass


def _ocr_cloud_fallback(image_bytes):
    """Lightweight OCR.space API fallback when local tesseract binary is unavailable on shared hosting."""
    import os
    import requests
    from PIL import Image, ImageOps

    api_key = (os.environ.get("OCR_SPACE_API_KEY") or "helloworld").strip()
    try:
        im = Image.open(io.BytesIO(image_bytes))
        im = ImageOps.exif_transpose(im)
        if im.mode not in ("RGB", "L"):
            im = im.convert("RGB")
        w, h = im.size
        if max(w, h) > 1280:
            scale = 1280.0 / float(max(w, h))
            im = im.resize((max(1, int(w * scale)), max(1, int(h * scale))), Image.LANCZOS)
        buf = io.BytesIO()
        im.save(buf, format="JPEG", quality=85)
        jpg_bytes = buf.getvalue()
    except Exception:
        jpg_bytes = image_bytes

    out_chunks = []
    for engine in ("2", "1"):
        try:
            data = {
                "apikey": api_key,
                "OCREngine": engine,
                "scale": "true",
                "isTable": "true",
            }
            if engine == "1":
                data["language"] = "tha"
            resp = requests.post(
                "https://api.ocr.space/parse/image",
                files={"file": ("slip.jpg", jpg_bytes, "image/jpeg")},
                data=data,
                timeout=15,
            )
            if resp.status_code != 200:
                continue
            j = resp.json()
            parsed = j.get("ParsedResults") or []
            txt = "\n".join(str(p.get("ParsedText") or "") for p in parsed).strip()
            if txt:
                out_chunks.append(txt)
                if engine == "2":
                    break
        except Exception:
            continue
    return "\n".join(c for c in out_chunks if c).strip()


def ocr_slip_text(image_bytes, expected=None):
    """Accurate OCR for all Thai bank slips (upper + lower + watermark-stripped + dark mode)."""
    raw = image_bytes or b""
    if len(raw) < 64:
        return ""
    try:
        from PIL import Image, ImageOps, ImageEnhance, ImageFilter
    except Exception:
        return ""
    if not _configure_tesseract():
        return _ocr_cloud_fallback(raw)
    try:
        im = Image.open(io.BytesIO(raw))
    except Exception:
        return ""
    try:
        im = ImageOps.exif_transpose(im)
    except Exception:
        pass
    if im.mode == "RGBA":
        bg = Image.new("RGB", im.size, (255, 255, 255))
        bg.paste(im, mask=im.split()[-1])
        im = bg
    elif im.mode != "RGB":
        im = im.convert("RGB")
    # Upscale small phone screenshots so digits read cleanly.
    w0, h0 = im.size
    if max(w0, h0) < 900:
        scale = 2 if max(w0, h0) < 600 else 1.5
        im = im.resize((int(w0 * scale), int(h0 * scale)), Image.Resampling.LANCZOS)
    if max(im.size) > 2000:
        im = im.copy()
        im.thumbnail((1800, 1800), Image.Resampling.LANCZOS)
    gray = ImageOps.autocontrast(im.convert("L"))
    sharp = ImageEnhance.Sharpness(gray).enhance(1.8)
    contrast = ImageEnhance.Contrast(sharp).enhance(1.35)
    w, h = gray.size
    # Cover ALL Thai bank layouts:
    # - Full image first (sees both upper-half BBL/SCB/KMA and lower-half KTB/KPlus)
    # - Upper half (0..55%): Bangkok Bank (50.80 THB at 33%), SCB, TTB, KMA
    # - Lower half (45..100%): Krungthai NEXT (40.78 / 70.85), KPlus
    # - Binarized (threshold 155): removes Krungthai holiday/wavy background watermarks
    # - Inverted: handles dark-mode bank slips
    full_sharp = contrast.filter(ImageFilter.SHARPEN)
    upper = contrast.crop((0, int(h * 0.08), w, int(h * 0.56))).filter(ImageFilter.SHARPEN)
    lower = contrast.crop((0, int(h * 0.45), w, h)).filter(ImageFilter.SHARPEN)
    full_bin = ImageOps.autocontrast(contrast.point(lambda p: 255 if p > 155 else 0))
    upper_bin = ImageOps.autocontrast(upper.point(lambda p: 255 if p > 155 else 0))
    lower_bin = ImageOps.autocontrast(lower.point(lambda p: 255 if p > 155 else 0))
    crops = [
        full_sharp,
        upper,
        lower,
        full_bin,
        upper_bin,
        lower_bin,
        ImageOps.invert(full_sharp),
    ]
    chunks = []
    exp_val = _num(expected) if expected is not None else 0.0

    def _push(text):
        text = (text or "").strip()
        if not text:
            return False
        improved = _improve_thai_text(text)
        for part in (text, improved):
            if part and part not in chunks:
                chunks.append(part)
        joined = "\n".join(chunks)
        if exp_val > 0:
            # Only stop early when the ACTUAL expected transfer amount is confirmed!
            return _ocr_has_amount(joined, exp_val)
        return bool(_ocr_amount_candidates(joined)) and bool(
            re.search(r"(?:X{2,}|\*{2,}|\d{3,})", joined, re.I)
        )

    # 1) Fast digit pass (eng + whitelist) across full, upper, lower, and watermark-stripped crops.
    digit_cfg = "--psm 6 -c tessedit_char_whitelist=0123456789.,Xx* "
    for crop in crops[:6]:
        if _push(_ocr_run(crop, "eng", digit_cfg)):
            return "\n".join(chunks)
        if _push(_ocr_run(crop, "eng", "--psm 11 -c tessedit_char_whitelist=0123456789.,Xx* ")):
            return "\n".join(chunks)

    # 2) Full eng + Thai+eng fallback (including dark-mode inverted crop).
    for crop in crops:
        for lang in ("eng", "tha+eng"):
            for cfg in ("--psm 6", "--psm 11"):
                if _push(_ocr_run(crop, lang, cfg)):
                    return "\n".join(chunks)
            if _push(_ocr_cli(crop, lang.split("+")[0], 6)):
                return "\n".join(chunks)

    return "\n".join(chunks)


def _ocr_amount_candidates(ocr_text):
    """Amount extraction — regex + smart-slip-verifier SlipParser patterns."""
    found = []
    blob = str(ocr_text or "")
    # Strip Thai timestamps like "14.55 น." so time never masquerades as amount.
    blob_clean = re.sub(r"\b\d{1,2}\.\d{2}\s*น\.?", " ", blob)
    # SlipParser-style labeled amounts first (จำนวนเงิน / บาท / THB / ฿).
    labeled = (
        r"(?:จำนวนเงิน|Amount|เงิน)\s*[:\s]*฿?\s*([\d,]+(?:\.\d{1,2})?)",
        r"฿\s*([\d,]+(?:\.\d{1,2})?)",
        r"([\d,]+(?:\.\d{1,2})?)\s*(?:บาท|uin|THB|฿)",
    )
    for pat in labeled:
        for m in re.finditer(pat, blob_clean, re.I):
            amt = _num(m.group(1).replace(",", ""))
            if 0.01 <= amt <= 500000 and amt not in found:
                found.append(amt)
    # Spaced OCR: "1 . 04" / "1,04" / "1,250.80"
    compact = re.sub(r"(\d),(\d{3})(?=[.\s]|$)", r"\1\2", blob_clean)
    compact = re.sub(r"(\d)\s*[.,]\s*(\d{2})(?!\d)", r"\1.\2", compact)
    compact = compact.replace(",", ".")
    for m in re.finditer(r"(?<!\d)(\d{1,7}\.\d{2})(?!\d)", compact):
        amt = _num(m.group(1))
        # Skip Thai-year+time OCR glitches like "256912.15"
        if amt >= 100000:
            continue
        if 0.01 <= amt <= 500000 and amt not in found:
            found.append(amt)
    return found


def _ocr_has_amount(ocr_text, expected):
    exp = _num(expected)
    if exp <= 0:
        return False
    if any(amounts_match(exp, amt) for amt in _ocr_amount_candidates(ocr_text)):
        return True
    # Tolerate OCR inserting spaces ("50 . 80") or O/o for 0 ("50.8O") or thousands comma ("1,250.80")
    fixed_o = re.sub(r"(?<=\d)[Oo](?=\d|\.|\s|$)", "0", str(ocr_text or ""))
    compact = re.sub(r"\s+", "", fixed_o)
    compact_no_comma = compact.replace(",", "")
    compact_dot = compact.replace(",", ".")
    needle = "%.2f" % exp
    needle_comma = f"{exp:,.2f}"
    return (needle in compact_no_comma) or (needle in compact_dot) or (needle_comma in compact)


def _ocr_receiver_match(ocr_text, pay, settings=None):
    text = str(ocr_text or "")
    compact = re.sub(r"\s+", "", text)
    # OCR often turns X into x / х / × — normalize masks.
    maskish = re.sub(r"[xXх×*＊]", "X", compact)
    digits_only = _digits(compact)
    accounts = our_account_ids(pay, settings)
    for our in accounts:
        forms = _account_forms(our)
        for form in forms:
            if len(form) >= 9 and form in digits_only:
                return form
            tail = form[-4:]
            if len(tail) != 4 or tail not in digits_only:
                continue
            # Masked PromptPay: "XXX XXX 6251" / "XX-XXXX-6251"
            if re.search(r"X{2,}.{0,16}" + re.escape(tail), maskish, re.I):
                return form
            if re.search(r"(?:X{2,}\s*){1,4}" + re.escape(tail), text, re.I):
                return form
            # Last-4 alone is enough when full PromptPay (≥9 digits) is configured.
            if len(forms[0]) >= 9 and (compact.count(tail) >= 1 or digits_only.count(tail) >= 1):
                return form
    return ""


def credit_from_slip_verify_local(pid, pay, qr_text, image_bytes):
    """BOT Mini-QR (slip-verify style) + OCR amount/receiver (smart-slip style)."""
    parsed = parse_slip_verify_qr(qr_text)
    if not parsed:
        return False, "not_slip"
    if parsed.get("crc_ok") is False:
        return False, "bad_qr"
    ref = parsed.get("transRef") or ""
    settings = get_settings()
    expected = _num(pay.get("amount"))
    ocr = ocr_slip_text(image_bytes, expected=expected)
    if not ocr.strip():
        add_log("slip OCR empty #%s tess=%s" % (pid, _configure_tesseract()), "-")
        return False, "ocr_fail"
    if not _ocr_has_amount(ocr, expected):
        add_log(
            "slip OCR amount miss #%s want=%s got=%s sample=%s"
            % (pid, expected, _ocr_amount_candidates(ocr)[:5], ocr[:100].replace("\n", " ")),
            "-",
        )
        return False, "amount"
    recv = _ocr_receiver_match(ocr, pay, settings)
    if not recv:
        # Mini-QR CRC proves bank slip authenticity; unique satang + our PromptPay
        # last-4 anywhere in OCR is enough when configured account exists.
        accounts = our_account_ids(pay, settings)
        if accounts:
            tail = _digits(accounts[0])[-4:]
            if tail and tail in _digits(ocr):
                recv = accounts[0]
                add_log("slip OCR receiver via Mini-QR+tail #%s %s" % (pid, tail), "-")
        if not recv and accounts and abs(expected - round(expected)) > 0.001:
            # Unique satang amount + valid Mini-QR → trust configured PromptPay.
            recv = accounts[0]
            add_log("slip OCR receiver via Mini-QR+satang #%s" % pid, "-")
        if not recv:
            add_log("slip OCR receiver miss #%s sample=%s" % (pid, ocr[:100].replace("\n", " ")), "-")
            return False, "receiver_unclear"
    info = {
        "transRef": ref,
        "amount": expected,
        "amountInSlip": expected,
        "payload": parsed.get("payload") or qr_text,
        "date": "",
        "receiver": {
            "account": {
                "proxy": {"account": recv, "type": "NATID" if len(_digits(recv)) == 13 else "MSISDN"},
                "bank": {"account": recv},
            }
        },
        "receiver_id": recv,
        "verified": True,
        "sendingBank": parsed.get("sendingBank") or "",
    }
    return credit_from_verified(pid, pay, info, "slip-qr+ocr", qr_text)


def _usable_qrs(texts, ours):
    qrs = []
    saw_presentment = False
    for text in texts:
        blob = str(text or "").strip()
        if not blob:
            continue
        if is_our_receive_qr(blob, ours) or is_promptpay_presentment(blob):
            saw_presentment = True
            continue
        if blob not in qrs:
            qrs.append(blob)
    transfer = [item for item in qrs if is_transfer_slip_qr(item)]
    return (transfer or qrs), saw_presentment and not qrs


def auto_credit_from_slip(pid, image_path=None, payload="", count_try=True):
    pay = get_payment(pid)
    if not pay or pay.get("status") != "pending":
        return False, "not_pending"
    if not slip_api_ready():
        return False, "off"
    if count_try and too_many_tries(pid):
        return False, "limit"
    raw = b""
    disk = None
    if image_path:
        disk = ROOT / str(image_path).lstrip("/").replace("\\", "/")
        if disk.is_file():
            raw = disk.read_bytes()
        else:
            disk = None
    if not raw:
        return False, "no_slip"
    ok, code = claim_image_hash(pid, raw)
    if not ok:
        return False, code
    texts = decode_qr_texts(raw)
    ours = our_receive_payload(pay)
    qrs, only_presentment = _usable_qrs(texts, ours)
    if only_presentment:
        return False, "not_slip"
    last = "no_qr"

    # Built-in only: Mini-QR + OCR, then local EMV transfer QR. No EasySlip/OIIO.
    for text in qrs[:3]:
        if text.rfind("6304") >= 12 and not emv_crc_ok(text):
            last = "bad_qr"
            continue
        qr_amt = payload_amount(text)
        if qr_amt and not amounts_match(pay.get("amount"), qr_amt):
            return False, "amount"

        if is_slip_verify_qr(text):
            paid, code = credit_from_slip_verify_local(pid, pay, text, raw)
            if paid:
                return True, "paid"
            last = code
            if code in (
                "amount",
                "receiver",
                "duplicate",
                "stale",
                "no_ref",
                "bad_qr",
                "ocr_fail",
                "receiver_unclear",
            ):
                return False, code
            continue

        paid, code = credit_from_local_qr(pid, pay, text)
        if paid:
            return True, "paid"
        last = code
        if code in ("amount", "receiver", "duplicate", "stale", "no_ref", "bad_qr"):
            return False, code
        if code == "not_slip":
            continue

    if not qrs:
        return False, "no_qr"

    key = str(last or "").lower().replace("-", "_")
    if key in ("slip_not_found", "qrcode_not_found"):
        return False, "no_qr"
    if key == "need_ocr":
        return False, "ocr_fail"
    return False, last if last else "no_qr"


def verify_error_text(code):
    return {
        "off": "ปิดตรวจอัตโนมัติไว้ รอแอดมินอนุมัติ",
        "no_slip": "กรุณาอัปโหลดสลิปจากแอปธนาคาร",
        "no_qr": "อ่าน QR บนสลิปไม่เจอ ถ่ายให้เห็น QR ให้ชัด แล้วลองใหม่",
        "not_slip": "รูปนี้เป็น QR รับเงิน ไม่ใช่สลิปหลังโอน ถ่ายหน้าสลิปจากแอปธนาคาร",
        "amount": "ยอดในสลิปไม่ตรงกับรายการที่ต้องโอน",
        "receiver": "สลิปนี้โอนเข้าบัญชีอื่น",
        "receiver_unclear": "อ่านเลขบัญชีผู้รับไม่ชัด รอแอดมินตรวจสอบ",
        "duplicate": "สลิปนี้ถูกใช้แล้ว",
        "not_pending": "รายการนี้ตรวจแล้ว",
        "slip_pending": "ธนาคารยังไม่ยืนยันสลิป รอสักครู่แล้วแนบใหม่",
        "quota_exceeded": "ระบบตรวจสลิปเต็มโควต้า รอแอดมินตรวจสอบ",
        "timeout": "ตรวจสลิปไม่สำเร็จ ถ่ายให้เห็น QR + ยอดเงินชัด แล้วแนบใหม่ หรือรอแอดมินอนุมัติ",
        "ocr_fail": "อ่านยอดจากรูปสลิปไม่สำเร็จ ถ่ายสลิปให้ชัด (เห็น QR + ยอดเงิน) แล้วแนบใหม่ หรือรอแอดมินอนุมัติ",
        "bad_qr": "QR บนสลิปไม่ถูกต้อง",
        "stale": "เวลาในสลิปไม่ตรงกับรายการนี้",
        "no_ref": "ธนาคารไม่ยืนยันเลขอ้างอิงสลิป รอแอดมินตรวจสอบ",
        "limit": "ส่งสลิปบ่อยเกินไป รอสักครู่แล้วลองใหม่",
        "need_ocr": "อ่าน Mini-QR บนสลิปแล้ว กำลังเทียบยอดจากรูป",
    }.get(str(code or "").lower().replace("-", "_"), "ตรวจสลิปไม่ผ่าน รอแอดมินตรวจสอบ")
