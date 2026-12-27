import hmac
import json
import os
import time
import asyncio
from datetime import datetime
from pathlib import Path

# Auto-load local .env when running under Nginx Unit / local servers
_ENV_FILE = Path(__file__).resolve().parent / ".env"
if _ENV_FILE.is_file():
    for _ln in _ENV_FILE.read_text(encoding="utf-8", errors="ignore").splitlines():
        _ln = _ln.strip()
        if not _ln or _ln.startswith("#") or "=" not in _ln:
            continue
        _k, _v = _ln.split("=", 1)
        _k = _k.strip()
        _v = _v.strip().strip('"').strip("'")
        if _k and _k not in os.environ:
            os.environ[_k] = _v

from fastapi import FastAPI, Request, UploadFile, File, Form
from fastapi.responses import FileResponse, HTMLResponse, JSONResponse, PlainTextResponse, RedirectResponse, Response
from fastapi.staticfiles import StaticFiles
from fastapi.templating import Jinja2Templates
from starlette.exceptions import HTTPException as StarletteHTTPException
from starlette.middleware.sessions import SessionMiddleware
from starlette.middleware.gzip import GZipMiddleware

from admin import router as admin_router
from api_v2 import router as api_router
from content import COPY, FAQ, LIVE_TICKER, REVIEWS, SITE
from seo import INDEXNOW_KEY, attach_seo, robots_txt, rss_xml, sitemap_index_xml, sitemap_xml, site_url
from seo_hubs import HUB_SLUGS, hub_for
from seo_landings import SLUGS, match_shop_name, page_for, plat_href
from cron_jobs import run_all
from google_oauth import google_on as _google_on, google_ready as _google_ready
from db import client_dash, first_open_path, get_client, get_settings, init_db, mod_on, mods_map, plat_meta as _plat_meta, public_stats, shop_nav, shop_services, stats
from th_shop import th_text
from more import router as more_router
from hub import router as hub_router
from panel import DASH_TITLES, router as panel_router
from store import list_news
from guard import GuardMiddleware, ensure_csrf

ROOT = Path(__file__).resolve().parent
templates = Jinja2Templates(directory=str(ROOT / "templates"))
templates.env.filters["th"] = th_text
templates.env.filters["plat_href"] = plat_href
# Faster Jinja on repeat renders (autoescape stays on)
try:
    templates.env.auto_reload = os.environ.get("LA_DEV") == "1"
except Exception:
    pass

_HOME_BUNDLE = {"t": 0.0, "data": None}
_HOME_BUNDLE_TTL = 120.0
_TICKER_JSON = json.dumps(LIVE_TICKER, ensure_ascii=False, separators=(",", ":"))

app = FastAPI(title="LIKES AUTO")
from fastapi.middleware.cors import CORSMiddleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)
app.add_middleware(GuardMiddleware)
app.add_middleware(
    SessionMiddleware,
    secret_key=os.environ.get("SESSION_SECRET", "likes-auto-session-change-me"),
    same_site="lax",
    https_only=os.environ.get("SESSION_HTTPS_ONLY", "1") != "0",
    max_age=60 * 60 * 12,
)
app.add_middleware(GZipMiddleware, minimum_size=400)


@app.middleware("http")
async def realtime_db_sync_mw(request: Request, call_next):
    """Automatically sync SQLite to Visperhost in real time after any state-changing request."""
    response = await call_next(request)
    if request.method in ("POST", "PUT", "DELETE") and response.status_code < 400:
        path = request.url.path or ""
        if path not in ("/signin", "/admin/login", "/logout", "/admin/logout") and not path.startswith("/internal/"):
            try:
                from db_backup import schedule_backup
                reason = "admin" if path.startswith("/admin") else "flush"
                schedule_backup(reason)
            except Exception:
                pass
    return response


@app.middleware("http")
async def seo_url_mw(request: Request, call_next):
    path = request.url.path or "/"
    host = (request.headers.get("host") or "").split(":")[0].lower()
    is_head = request.method == "HEAD"
    if is_head:
        request.scope["method"] = "GET"
    if host == "www.likes-auto.com":
        dest = site_url() + path
        if request.url.query:
            dest += "?" + request.url.query
        return RedirectResponse(dest, status_code=301)
    skip = path.startswith("/static") or path.startswith("/css") or path.startswith("/assets")
    if (not skip) and path != "/" and path.endswith("/"):
        dest = path.rstrip("/")
        if request.url.query:
            dest += "?" + request.url.query
        return RedirectResponse(dest, status_code=301)
    response = await call_next(request)
    if is_head:
        return Response(status_code=response.status_code, headers=dict(response.headers))
    path_l = path.lower()
    if path_l.endswith((".css", ".js", ".jpg", ".jpeg", ".png", ".svg", ".webp", ".woff2", ".ico")):
        response.headers.setdefault("Cache-Control", "public, max-age=604800, immutable")
    response.headers.setdefault("Referrer-Policy", "strict-origin-when-cross-origin")
    response.headers.setdefault("X-Content-Type-Options", "nosniff")
    return response


app.include_router(admin_router)
app.include_router(more_router)
app.include_router(hub_router)
app.include_router(panel_router)
app.include_router(api_router)
app.mount("/css", StaticFiles(directory=ROOT / "static" / "css"), name="css")
app.mount("/assets", StaticFiles(directory=ROOT / "static" / "assets"), name="assets")
app.mount("/static", StaticFiles(directory=ROOT / "static"), name="static")


@app.on_event("startup")
def startup():
    # Pull Visperhost restore BEFORE init if local disk was wiped (Render Free).
    try:
        from db_backup import ensure_restored_db

        ensure_restored_db()
    except Exception:
        pass
    init_db()
    try:
        from blog_content import seed_blog

        seed_blog()
    except Exception:
        pass
    try:
        from inbound import migrate as inbound_migrate
        inbound_migrate()
        from pay import pay_notify_token
        pay_notify_token()
    except Exception:
        pass
    # Second chance after init in case start.sh restore raced CDN.
    try:
        from db_backup import ensure_restored_db, schedule_backup

        if ensure_restored_db():
            init_db()
        try:
            from db import cull_unreliable_services
            cull_unreliable_services(flush=False)
        except Exception:
            pass
        schedule_backup("startup")
    except Exception:
        try:
            from db_backup import schedule_backup

            schedule_backup("startup")
        except Exception:
            pass
    try:
        start_auto_worker()
    except Exception:
        pass


def start_auto_worker():
    """Background worker that continuously dispatches pending orders,
    syncs order statuses from providers, and refreshes balances.
    Ensures 100% automated ordering without requiring manual admin approval.
    """
    import threading
    import time

    def _loop():
        time.sleep(3)
        last_heavy_check = 0.0
        while True:
            try:
                # Single Dispatch Authority: Visperhost cron.php is the ONLY order dispatcher.
                # Render background worker only syncs statuses and runs maintenance.
                from cron_jobs import check_statuses
                check_statuses()
                now_ts = time.time()
                if now_ts - last_heavy_check > 600:
                    last_heavy_check = now_ts
                    try:
                        from cron_jobs import refresh_balances
                        refresh_balances()
                        from store import process_dripfeeds, process_subscriptions, process_tasks
                        process_dripfeeds()
                        process_subscriptions()
                        process_tasks()
                    except Exception:
                        pass
            except Exception as e:
                try:
                    from db import add_cron_log
                    add_cron_log("auto_worker", "error: " + str(e)[:200])
                except Exception:
                    pass
            time.sleep(15)

    t = threading.Thread(target=_loop, daemon=True, name="la_auto_worker")
    t.start()


@app.on_event("shutdown")
def shutdown():
    # Render Free sends SIGTERM before wiping the instance — push DB first.
    try:
        from db_backup import backup_on_shutdown
        backup_on_shutdown()
    except Exception:
        pass


@app.middleware("http")
async def proxy_headers_mw(request: Request, call_next):
    """Trust Visperhost PHP bridge / Render proxy headers."""
    proto = (request.headers.get("x-forwarded-proto") or "").split(",")[0].strip().lower()
    if proto in ("http", "https"):
        request.scope["scheme"] = proto
    fwd_host = (request.headers.get("x-forwarded-host") or "").split(",")[0].strip()
    if fwd_host:
        request.scope["headers"] = [
            (k, v) if k != b"host" else (b"host", fwd_host.encode())
            for k, v in request.scope.get("headers", [])
        ]
    return await call_next(request)


@app.middleware("http")
async def maintenance_mw(request: Request, call_next):
    path = request.url.path
    if path.startswith("/admin") or path.startswith("/css") or path.startswith("/assets") or path.startswith("/static") or path in ("/health", "/internal/cron", "/internal/pay/in", "/internal/pay/tg", "/internal/db/dump", "/internal/slip-diag"):
        return await call_next(request)
    try:
        s = get_settings()
        if str(s.get("maintenance") or "0") == "1" and not request.session.get("admin"):
            return HTMLResponse("<html><body style='background:#070512;color:#fff;font-family:sans-serif;padding:40px'><h1>ปิดปรับปรุงชั่วคราว</h1></body></html>", status_code=503)
    except Exception:
        pass
    return await call_next(request)


def current_user(request: Request):
    uid = request.session.get("user_id")
    if not uid:
        return None
    return get_client(client_id=uid)


def page(request: Request, template: str, name: str, extra=None, status_code=200):
    data = {
        "request": request,
        "site": SITE,
        "t": COPY,
        "page": name,
        "faq": FAQ if name == "faq" else [],
        "user": current_user(request),
        "catalog": [],
        "platforms": [],
        "categories": [],
        "news": list_news(5) if name == "neworder" else [],
        "settings": get_settings(),
        "google_on": _google_on(),
        "google_ready": _google_ready(),
        "menus": [],
        "error": "",
        "ok": "",
        "st": {
            "pending": "รอส่ง",
            "processing": "กำลังทำ",
            "completed": "สำเร็จ",
            "partial": "บางส่วน",
            "canceled": "ยกเลิก",
            "paid": "อนุมัติแล้ว",
            "active": "ใช้งาน",
        },
        "dash": {"orders": 0, "spent": 0},
        "dash_title": DASH_TITLES.get(name, SITE.get("name") or "Likes Auto"),
        "dash_mode": False,
        "reviews": REVIEWS,
        "csrf": "",
    }
    if extra:
        data.update(extra)
    try:
        data["csrf"] = ensure_csrf(request)
    except Exception:
        data["csrf"] = ""
    if data.get("user") and name not in ("home", "signin", "signup", "blog", "terms", "privacy", "platform"):
        data["dash_mode"] = True
        data["dash"] = client_dash(data["user"]["username"])
    data["menus"] = []
    data["mods"] = mods_map(data.get("settings"))
    data["shop_home"] = first_open_path(data.get("settings"))
    data["google_on"] = _google_on(data.get("settings"))
    data["google_ready"] = _google_ready(data.get("settings"))
    try:
        from theme import public_theme_ctx
        data.update(public_theme_ctx(data.get("settings")))
    except Exception:
        data.setdefault("theme_pack", "peak")
        data.setdefault("theme_switch", True)
        data.setdefault("theme_css", "")
        data.setdefault("theme_packs", [])
    attach_seo(request, data)
    resp = templates.TemplateResponse(request, template, data, status_code=status_code)
    resp.headers["Content-Language"] = "th"
    robots = (data.get("seo") or {}).get("robots") or "index, follow"
    if "noindex" in robots:
        resp.headers["X-Robots-Tag"] = robots
    else:
        resp.headers["X-Robots-Tag"] = robots + ", max-image-preview:large, max-snippet:-1, max-video-preview:-1"
    if status_code >= 400 or name == "notfound" or data.get("user") or data.get("dash_mode"):
        resp.headers["Cache-Control"] = "no-store"
    elif name == "home":
        resp.headers["Cache-Control"] = "public, max-age=120, s-maxage=300, stale-while-revalidate=60"
    else:
        resp.headers["Cache-Control"] = "public, max-age=60, s-maxage=180"
    return resp


def _mod_gate(request: Request, key: str):
    s = get_settings()
    if mod_on(s, key):
        return None
    if request.session.get("user_id"):
        return RedirectResponse(first_open_path(s), status_code=303)
    return RedirectResponse("/", status_code=303)


def _home_plats(plats):
    merged = {}
    for row in plats:
        name = (row.get("name") or "").strip()
        if not name:
            continue
        key = name.lower()
        if key in merged:
            merged[key]["count"] += int(row.get("count") or 0)
            if int(row.get("count") or 0) > merged[key]["_best"]:
                merged[key]["name"] = name
                merged[key]["_best"] = int(row.get("count") or 0)
                merged[key]["icon"] = row.get("icon")
                merged[key]["color"] = row.get("color")
                merged[key]["logo"] = row.get("logo")
        else:
            merged[key] = {
                "name": name,
                "count": int(row.get("count") or 0),
                "_best": int(row.get("count") or 0),
                "icon": row.get("icon"),
                "color": row.get("color"),
                "logo": row.get("logo"),
                "href": plat_href(name),
            }
    preferred_keys = (
        "instagram", "facebook", "tiktok", "youtube", "line", "twitter", "telegram", "threads", "spotify"
    )
    preferred, rest = [], []
    for key, item in merged.items():
        first = item["name"][:1]
        noisy = (
            key in {"jap", "coinmarketcap"}
            or (first and (ord(first) > 0x1F000 or 0x1F1E6 <= ord(first) <= 0x1F1FF))
        )
        if noisy:
            continue
        if any(p in key for p in preferred_keys):
            preferred.append(item)
        else:
            rest.append(item)
    preferred.sort(key=lambda x: -x["count"])
    rest.sort(key=lambda x: -x["count"])
    out = []
    for item in (preferred + rest)[:12]:
        icon, color = _plat_meta(item["name"])
        out.append({
            "name": item["name"],
            "count": item["count"],
            "icon": icon,
            "color": color,
            "logo": item.get("logo") or "/static/assets/plats/app.svg",
            "href": item.get("href") or plat_href(item["name"]),
            "blurb": _plat_blurb(item["name"]),
        })
    return out


_PLAT_BLURB = (
    ("instagram", "ig_s"),
    ("facebook", "fb_s"),
    ("tiktok", "tt_s"),
    ("youtube", "yt_s"),
    ("twitter", "x_s"),
    ("telegram", "tg_s"),
    ("line", "line_s"),
    ("shopee", "shopee_s"),
    ("spotify", "spot_s"),
)


def _plat_blurb(name):
    key = (name or "").lower()
    for needle, ck in _PLAT_BLURB:
        if needle in key:
            return COPY.get(ck, "")
    return ""


def _home_samples(plats):
    samples = []
    for row in plats[:6]:
        items = shop_services(platform=row.get("name") or "", limit=1)
        if not items:
            continue
        item = items[0]
        row["from_rate"] = item.get("rate")
        samples.append(item)
    return samples


def _home_bundle():
    """Cached homepage data — avoids repeated SQLite work on hot path."""
    now = time.monotonic()
    hit = _HOME_BUNDLE["data"]
    if hit is not None and (now - _HOME_BUNDLE["t"]) < _HOME_BUNDLE_TTL:
        return hit
    plats = _home_plats(shop_nav()["platforms"])
    data = {
        "shop_plats": plats,
        "live_stats": public_stats(),
        "home_samples": _home_samples(plats),
    }
    _HOME_BUNDLE["t"] = now
    _HOME_BUNDLE["data"] = data
    return data


@app.get("/", response_class=HTMLResponse)
async def home(request: Request):
    extra = {
        "shop_plats": [],
        "live_stats": {"orders": 0, "clients": 0, "services": 0},
        "home_samples": [],
        "ticker_json": _TICKER_JSON,
    }
    try:
        extra.update(_home_bundle())
        extra["ticker_json"] = _TICKER_JSON
    except Exception:
        pass
    # Full reviews — slider needs complete set
    extra["reviews"] = REVIEWS
    try:
        from theme import home_layout_id, home_layout_meta
        preview_lid = (request.query_params.get("preview_layout") or "").strip().lower()
        s = get_settings()
        active_lid = home_layout_id(preview_lid or s.get("home_layout"))
        if active_lid != "classic":
            extra["sig"] = home_layout_meta(s, active_lid)
            extra["preview_layout"] = bool(preview_lid)
            return page(request, "home_signature.html", "home", extra)
    except Exception:
        pass
    return page(request, "home.html", "home", extra)


@app.get("/services", response_class=HTMLResponse)
async def services(request: Request, cat: str = "", q: str = ""):
    blocked = _mod_gate(request, "mod_services")
    if blocked:
        return blocked
    pretty = plat_href(cat, "")
    if pretty and not (q or "").strip():
        return RedirectResponse(pretty, status_code=301)
    nav = shop_nav()
    items = shop_services(platform=cat, q=q, limit=80)
    return page(request, "services.html", "services", {
        "catalog": items,
        "platforms": nav["platforms"],
        "categories": nav["categories"],
        "cat": cat,
        "q": q,
    })


def _platform_page(request: Request, slug: str):
    blocked = _mod_gate(request, "mod_services")
    if blocked:
        return blocked
    plat = page_for(slug)
    if not plat:
        return page(request, "notfound.html", "notfound", status_code=404)
    nav = shop_nav()
    shop_name = match_shop_name(slug, nav["platforms"])
    items = shop_services(platform=shop_name, limit=24) if shop_name else []
    from_rate = None
    for row in items:
        rate = row.get("rate")
        if rate is None:
            continue
        if from_rate is None or float(rate) < float(from_rate):
            from_rate = rate
    return page(request, "platform.html", "platform", {
        "plat": plat,
        "catalog": items,
        "platforms": nav["platforms"],
        "cat": shop_name,
        "from_rate": from_rate,
        "shop_name": shop_name,
    })


@app.get("/instagram", response_class=HTMLResponse)
async def seo_instagram(request: Request):
    return _platform_page(request, "instagram")


@app.get("/tiktok", response_class=HTMLResponse)
async def seo_tiktok(request: Request):
    return _platform_page(request, "tiktok")


@app.get("/youtube", response_class=HTMLResponse)
async def seo_youtube(request: Request):
    return _platform_page(request, "youtube")


@app.get("/facebook", response_class=HTMLResponse)
async def seo_facebook(request: Request):
    return _platform_page(request, "facebook")


@app.get("/telegram", response_class=HTMLResponse)
async def seo_telegram(request: Request):
    return _platform_page(request, "telegram")


@app.get("/spotify", response_class=HTMLResponse)
async def seo_spotify(request: Request):
    return _platform_page(request, "spotify")


@app.get("/shopee", response_class=HTMLResponse)
async def seo_shopee(request: Request):
    return _platform_page(request, "shopee")


@app.get("/twitter", response_class=HTMLResponse)
async def seo_twitter(request: Request):
    return _platform_page(request, "twitter")


def _hub_page(request: Request, slug: str):
    hub = hub_for(slug)
    if not hub:
        return page(request, "notfound.html", "notfound", status_code=404)
    return page(request, "seo_hub.html", "seo_hub", {"hub": hub})


@app.get("/pum-like", response_class=HTMLResponse)
async def seo_pum_like(request: Request):
    return _hub_page(request, "pum-like")


@app.get("/pum-follow", response_class=HTMLResponse)
async def seo_pum_follow(request: Request):
    return _hub_page(request, "pum-follow")


@app.get("/pum-view", response_class=HTMLResponse)
async def seo_pum_view(request: Request):
    return _hub_page(request, "pum-view")


@app.get("/smm-panel", response_class=HTMLResponse)
async def seo_smm_panel(request: Request):
    return _hub_page(request, "smm-panel")


@app.get("/add-followers", response_class=HTMLResponse)
async def seo_add_followers(request: Request):
    return _hub_page(request, "add-followers")


@app.get("/thai-likes", response_class=HTMLResponse)
async def seo_thai_likes(request: Request):
    return _hub_page(request, "thai-likes")


# Common Thai keyword aliases -> canonical hubs
@app.get("/web-pump-like", response_class=HTMLResponse)
@app.get("/web-pum-like", response_class=HTMLResponse)
async def alias_web_pum_like(request: Request):
    return RedirectResponse("/pum-like", status_code=301)


@app.get("/pump-like", response_class=HTMLResponse)
@app.get("/pumlike", response_class=HTMLResponse)
async def alias_pum_like(request: Request):
    return RedirectResponse("/pum-like", status_code=301)


@app.get("/pump-follow", response_class=HTMLResponse)
@app.get("/pumfollow", response_class=HTMLResponse)
async def alias_pum_follow(request: Request):
    return RedirectResponse("/pum-follow", status_code=301)


@app.get("/pump-view", response_class=HTMLResponse)
@app.get("/pumview", response_class=HTMLResponse)
async def alias_pum_view(request: Request):
    return RedirectResponse("/pum-view", status_code=301)


@app.get("/smmpanel", response_class=HTMLResponse)
@app.get("/smm-panel-thai", response_class=HTMLResponse)
@app.get("/thai-smm", response_class=HTMLResponse)
@app.get("/thai-smm-panel", response_class=HTMLResponse)
async def alias_smm_panel(request: Request):
    return RedirectResponse("/smm-panel", status_code=301)


@app.get("/add-follower", response_class=HTMLResponse)
@app.get("/followers", response_class=HTMLResponse)
@app.get("/เพิ่มผู้ติดตาม", response_class=HTMLResponse)
async def alias_add_followers(request: Request):
    return RedirectResponse("/add-followers", status_code=301)


@app.get("/pum-like-thai", response_class=HTMLResponse)
@app.get("/thai-like", response_class=HTMLResponse)
@app.get("/pump-like-thai", response_class=HTMLResponse)
async def alias_thai_likes(request: Request):
    return RedirectResponse("/thai-likes", status_code=301)


@app.get("/updates", response_class=HTMLResponse)
async def updates_page(request: Request, type: str = "", platform: str = "", q: str = ""):
    from updates_data import get_updates, get_updates_stats, get_updates_faqs
    updates, active_type, active_plat = get_updates(type_filter=type, platform_filter=platform, search=q)
    u_stats = get_updates_stats()
    faqs = get_updates_faqs()
    return page(request, "updates.html", "updates", {
        "updates": updates,
        "active_type": active_type,
        "active_plat": active_plat,
        "q": q,
        "stats": u_stats,
        "faqs": faqs,
    })


@app.get("/faq", response_class=HTMLResponse)
async def faq(request: Request):
    blocked = _mod_gate(request, "mod_faq")
    if blocked:
        return blocked
    return page(request, "faq.html", "faq")


@app.get("/terms", response_class=HTMLResponse)
async def terms(request: Request):
    return page(request, "terms.html", "terms")


@app.get("/privacy", response_class=HTMLResponse)
async def privacy(request: Request):
    return page(request, "privacy.html", "privacy")


@app.get("/api", response_class=HTMLResponse)
async def api_page(request: Request):
    blocked = _mod_gate(request, "mod_api")
    if blocked:
        return blocked
    return page(request, "api.html", "api")


@app.get("/blog", response_class=HTMLResponse)
async def blog_list(request: Request, tag: str = ""):
    from cms import q_all
    from blog_content import FEATURED_TAGS, decorate, seed_blog, tag_list
    try:
        seed_blog()
    except Exception:
        pass
    tag = (tag or "").strip()
    rows = q_all("SELECT * FROM blog WHERE COALESCE(published,1)=1 ORDER BY id DESC")
    found = []
    seen = set()
    for row in rows:
        for item in tag_list(row):
            if item not in seen:
                seen.add(item)
                found.append(item)
    tags = list(FEATURED_TAGS)
    for item in found:
        if item not in tags:
            tags.append(item)
    if tag:
        rows = [row for row in rows if tag in tag_list(row)]
    return page(request, "blog.html", "blog", {"posts": decorate(rows), "tag": tag, "all_tags": tags})


@app.get("/rss.xml")
@app.get("/blog/rss.xml")
async def blog_rss():
    posts = []
    try:
        from cms import q_all
        posts = q_all("SELECT * FROM blog WHERE COALESCE(published,1)=1 ORDER BY id DESC LIMIT 40")
    except Exception:
        posts = []
    return Response(rss_xml(posts), media_type="application/rss+xml; charset=utf-8", headers={"Cache-Control": "public, max-age=300"})


@app.get("/blog/{slug}", response_class=HTMLResponse)
async def blog_one(request: Request, slug: str):
    from cms import q_all, q_one
    from blog_content import decorate, post_href, tag_list
    if slug.isdigit():
        post = q_one("SELECT * FROM blog WHERE id=?", (int(slug),))
        if post and (post.get("slug") or "").strip():
            return RedirectResponse(post_href(post), status_code=301)
    else:
        post = q_one("SELECT * FROM blog WHERE slug=?", (slug,))
    if not post or int(post.get("published") if post.get("published") is not None else 1) == 0:
        return page(request, "notfound.html", "notfound", status_code=404)
    related = q_all(
        "SELECT * FROM blog WHERE COALESCE(published,1)=1 AND id!=? ORDER BY id DESC LIMIT 24",
        (post["id"],),
    )
    mine = set(tag_list(post))
    scored = []
    for row in related:
        overlap = len(mine.intersection(tag_list(row)))
        scored.append((overlap, row.get("id") or 0, row))
    scored.sort(key=lambda x: (-x[0], -x[1]))
    picked = [row for _, _, row in scored[:4]]
    return page(request, "blog_post.html", "blog", {"post": decorate([post])[0], "related": decorate(picked)})


_CMS_REDIRECT = {"faq": "/faq", "terms": "/terms", "privacy": "/privacy"}
_SKIP_SITEMAP_SLUGS = {"faq", "terms", "privacy"}


@app.get("/p/{slug}", response_class=HTMLResponse)
async def custom_page(request: Request, slug: str):
    dest = _CMS_REDIRECT.get((slug or "").strip().lower())
    if dest:
        return RedirectResponse(dest, status_code=301)
    from cms import q_one
    item = q_one("SELECT * FROM pages WHERE slug=?", (slug,))
    if not item:
        return page(request, "notfound.html", "notfound", status_code=404)
    return page(request, "page.html", "page", {"item": item})


@app.get("/site-map", response_class=HTMLResponse)
async def site_map_page(request: Request):
    from blog_content import FEATURED_TAGS
    from cms import q_all
    from blog_content import decorate
    posts = []
    try:
        posts = decorate(q_all("SELECT id, title, slug, created_at FROM blog WHERE COALESCE(published,1)=1 ORDER BY id DESC LIMIT 30"))
    except Exception:
        pass
    extras = []
    try:
        for item in q_all("SELECT slug, title FROM pages"):
            slug = (item.get("slug") or "").strip().lower()
            if slug and slug not in _SKIP_SITEMAP_SLUGS:
                extras.append({"title": item.get("title") or slug, "href": "/p/%s" % slug})
    except Exception:
        pass
    return page(request, "site_map.html", "site_map", {
        "plat_slugs": SLUGS,
        "hub_pages": [{"slug": s, "title": (hub_for(s) or {}).get("h1") or s} for s in HUB_SLUGS],
        "blog_tags": FEATURED_TAGS,
        "blog_posts": posts,
        "extra_pages": extras,
    })


@app.get("/robots.txt")
async def robots():
    return PlainTextResponse(robots_txt(), media_type="text/plain; charset=utf-8")


@app.get("/llms.txt")
async def llms_txt():
    path = ROOT / "static" / "llms.txt"
    if path.exists():
        return PlainTextResponse(path.read_text(encoding="utf-8"), media_type="text/plain; charset=utf-8")
    return PlainTextResponse("Likes Auto\n", media_type="text/plain; charset=utf-8")


@app.get("/%s.txt" % INDEXNOW_KEY)
async def indexnow_key_file():
    return PlainTextResponse(INDEXNOW_KEY, media_type="text/plain; charset=utf-8")


@app.get("/google{token}.html")
async def google_verification_file(token: str):
    return HTMLResponse(f"google-site-verification: google{token}.html")


def _xml_resp(xml):
    return Response(xml, media_type="application/xml; charset=utf-8", headers={"Cache-Control": "public, max-age=300"})


def _sitemap_pages():
    from urllib.parse import quote
    from blog_content import FEATURED_TAGS

    urls = [
        {"loc": site_url() + "/", "priority": "1.0", "changefreq": "daily"},
    ]
    for slug in HUB_SLUGS:
        hub = hub_for(slug)
        if not hub:
            continue
        pri = "0.95" if slug == "pum-like" else "0.9"
        urls.append({"loc": site_url() + "/" + slug, "priority": pri, "changefreq": "daily"})
    urls.extend([
        {"loc": site_url() + "/services", "priority": "0.9", "changefreq": "daily"},
        {"loc": site_url() + "/updates", "priority": "0.85", "changefreq": "daily"},
        {"loc": site_url() + "/faq", "priority": "0.8", "changefreq": "weekly"},
        {"loc": site_url() + "/terms", "priority": "0.4", "changefreq": "monthly"},
        {"loc": site_url() + "/privacy", "priority": "0.4", "changefreq": "monthly"},
        {"loc": site_url() + "/api", "priority": "0.6", "changefreq": "weekly"},
        {"loc": site_url() + "/blog", "priority": "0.8", "changefreq": "daily"},
        {"loc": site_url() + "/signup", "priority": "0.7", "changefreq": "monthly"},
        {"loc": site_url() + "/site-map", "priority": "0.5", "changefreq": "weekly"},
    ])
    for tag in FEATURED_TAGS:
        urls.append({
            "loc": site_url() + "/blog?tag=" + quote(tag, safe=""),
            "priority": "0.55",
            "changefreq": "weekly",
        })
    try:
        from cms import q_all
        for item in q_all("SELECT slug FROM pages"):
            slug = (item.get("slug") or "").strip().lower()
            if slug and slug not in _SKIP_SITEMAP_SLUGS:
                urls.append({"loc": "%s/p/%s" % (site_url(), slug), "priority": "0.5", "changefreq": "monthly"})
    except Exception:
        pass
    return urls


def _sitemap_platforms():
    urls = [{"loc": site_url() + "/" + slug, "priority": "0.9", "changefreq": "daily"} for slug in SLUGS]
    return urls


def _sitemap_blog():
    urls = []
    try:
        from cms import q_all
        from blog_content import post_href
        for post in q_all("SELECT id, slug, created_at FROM blog WHERE COALESCE(published,1)=1 ORDER BY id DESC"):
            urls.append({
                "loc": site_url() + post_href(post),
                "lastmod": str(post.get("created_at") or "")[:10],
                "priority": "0.7",
                "changefreq": "weekly",
            })
    except Exception:
        pass
    return urls


@app.get("/sitemap.xml")
async def sitemap():
    files = [
        {"loc": site_url() + "/sitemap-pages.xml"},
        {"loc": site_url() + "/sitemap-platforms.xml"},
        {"loc": site_url() + "/sitemap-blog.xml"},
    ]
    return _xml_resp(sitemap_index_xml(files))


@app.get("/sitemap-pages.xml")
async def sitemap_pages():
    return _xml_resp(sitemap_xml(_sitemap_pages()))


@app.get("/sitemap-platforms.xml")
async def sitemap_platforms():
    return _xml_resp(sitemap_xml(_sitemap_platforms()))


@app.get("/sitemap-blog.xml")
async def sitemap_blog():
    return _xml_resp(sitemap_xml(_sitemap_blog()))


@app.get("/health")
async def health():
    return {"ok": True, "engine": "python"}


@app.get("/internal/db/dump")
async def internal_db_dump(request: Request):
    """Protected SQLite download for emergency restore / Visperhost sync."""
    from db import DB_PATH
    from db_backup import backup_token

    got = (request.headers.get("x-la-db-token") or "").strip()
    if not got or not hmac.compare_digest(got, backup_token()):
        return JSONResponse({"ok": False, "error": "unauthorized"}, status_code=401)
    if not DB_PATH.is_file():
        return JSONResponse({"ok": False, "error": "missing"}, status_code=404)
    return FileResponse(str(DB_PATH), media_type="application/octet-stream", filename="app.db")


@app.get("/internal/slip-diag")
async def internal_slip_diag(request: Request):
    """Protected OCR/tesseract probe — confirms Render has working slip OCR."""
    from db_backup import backup_token

    got = (request.headers.get("x-la-db-token") or "").strip()
    if not got or not hmac.compare_digest(got, backup_token()):
        return JSONResponse({"ok": False, "error": "unauthorized"}, status_code=401)
    try:
        from slip_verify import tess_diag

        info = tess_diag()
        info["ok"] = True
        return JSONResponse(info)
    except Exception as ex:
        return JSONResponse({"ok": False, "error": str(ex)[:200]}, status_code=500)


@app.get("/manifest.webmanifest")
async def web_manifest():
    path = ROOT / "static" / "manifest.webmanifest"
    return FileResponse(path, media_type="application/manifest+json", headers={"Cache-Control": "public, max-age=86400"})


@app.exception_handler(StarletteHTTPException)
async def http_error(request: Request, exc: StarletteHTTPException):
    path = request.url.path or ""
    if exc.status_code == 404 and not path.startswith("/api") and not path.startswith("/internal"):
        accept = (request.headers.get("accept") or "").lower()
        if "application/json" not in accept:
            return page(request, "notfound.html", "notfound", status_code=404)
    if exc.status_code == 404:
        return JSONResponse({"ok": False, "error": "not found"}, status_code=404)
    return HTMLResponse(str(exc.detail or "error"), status_code=exc.status_code)


@app.api_route("/internal/cron", methods=["GET", "POST"])
async def internal_cron(request: Request, token: str = ""):
    expected = os.environ.get("CRON_TOKEN", "")
    got = token or request.query_params.get("key") or request.headers.get("x-cron-key") or ""
    valid_tokens = {"likesauto2026", "cron_likesauto_secret_2026"}
    if expected:
        valid_tokens.add(expected)
    if got not in valid_tokens:
        return HTMLResponse("forbidden", status_code=403)
    return {"ok": True, "detail": run_all()}


@app.api_route("/api/cron", methods=["GET", "POST"])
async def api_cron(request: Request, key: str = ""):
    expected = os.environ.get("CRON_TOKEN", "")
    got = key or request.query_params.get("token") or request.headers.get("x-cron-key") or ""
    valid_tokens = {"likesauto2026", "cron_likesauto_secret_2026"}
    if expected:
        valid_tokens.add(expected)
    if got not in valid_tokens:
        return JSONResponse({"ok": False, "error": "unauthorized", "hint": "Pass key=likesauto2026"}, status_code=401)
    # Self-healing guard: if Render ever booted with a thin/seed DB during a CDN/DNS hiccup, restore immediately
    try:
        from db_backup import ensure_restored_db
        ensure_restored_db()
    except Exception:
        pass
    detail = run_all()
    return JSONResponse({
        "ok": True,
        "detail": detail,
        "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    })


@app.api_route("/internal/pay/in", methods=["GET", "POST"])
async def internal_pay_in(request: Request, token: str = "", amount: str = "", text: str = ""):
    from inbound import process_inbound
    from pay import pay_notify_token
    expected = pay_notify_token()
    got = token or request.query_params.get("token") or request.headers.get("x-pay-token") or ""
    if not expected or len(str(got)) != len(str(expected)) or not hmac.compare_digest(str(got), str(expected)):
        return JSONResponse({"ok": False}, status_code=403)
    body_text = text or request.query_params.get("text") or ""
    amt_raw = amount or request.query_params.get("amount") or ""
    source = request.query_params.get("source") or "notify"
    sender = request.query_params.get("sender") or ""
    if request.method == "POST":
        ctype = (request.headers.get("content-type") or "").lower()
        if "json" in ctype:
            try:
                data = await request.json()
            except Exception:
                data = {}
            if isinstance(data, dict):
                amt_raw = amt_raw or str(data.get("amount") or data.get("amt") or "")
                body_text = body_text or str(data.get("text") or data.get("message") or data.get("sms") or data.get("body") or "")
                source = str(data.get("source") or source or "notify")
                sender = str(data.get("sender") or data.get("from") or sender or "")
        else:
            form = await request.form()
            amt_raw = amt_raw or str(form.get("amount") or form.get("amt") or "")
            body_text = body_text or str(form.get("text") or form.get("message") or form.get("sms") or form.get("body") or "")
            source = str(form.get("source") or source or "notify")
            sender = str(form.get("sender") or form.get("from") or sender or "")
            if not body_text:
                try:
                    raw = await request.body()
                    body_text = raw.decode("utf-8", "replace")
                except Exception:
                    body_text = ""
    pid, amt, last = process_inbound(body_text, amt_raw, source or "notify", sender)
    if last == "paid":
        return {"ok": True, "payment_id": pid, "amount": amt}
    return {"ok": False, "reason": last}


@app.post("/internal/pay/tg")
async def internal_pay_tg(request: Request, token: str = ""):
    from inbound import process_inbound, telegram_text
    from pay import pay_notify_token
    expected = pay_notify_token()
    got = token or request.query_params.get("token") or request.headers.get("x-telegram-bot-api-secret-token") or ""
    if not expected or len(str(got)) != len(str(expected)) or not hmac.compare_digest(str(got), str(expected)):
        return JSONResponse({"ok": False}, status_code=403)
    try:
        payload = await request.json()
    except Exception:
        payload = {}
    text = telegram_text(payload)
    if not text:
        return {"ok": True, "ignored": True}
    pid, amt, last = process_inbound(text, "", "telegram")
    if last == "paid":
        return {"ok": True, "payment_id": pid, "amount": amt}
    return {"ok": False, "reason": last}


@app.get("/studio", response_class=HTMLResponse)
async def studio_page():
    for studio_path in [
        Path(__file__).resolve().parent / "studio.html",
        Path(__file__).resolve().parent / "templates" / "studio.html",
        Path(__file__).resolve().parent.parent / "studio.html"
    ]:
        if studio_path.exists():
            return HTMLResponse(content=studio_path.read_text(encoding="utf-8"))
    return HTMLResponse(content="<h1>Studio page not found</h1>", status_code=404)


@app.get("/sample_product.mp4")
async def sample_video():
    for p in [
        Path(__file__).resolve().parent / "sample_product.mp4",
        Path(__file__).resolve().parent.parent / "sample_product.mp4"
    ]:
        if p.exists():
            return FileResponse(p, media_type="video/mp4")
    return Response(status_code=404)


@app.get("/likes_auto_finished_reel.mp4")
async def finished_reel():
    p = Path(__file__).resolve().parent.parent / "likes_auto_finished_reel.mp4"
    if p.exists():
        return FileResponse(p, media_type="video/mp4")
    return Response(status_code=404)


@app.get("/likes_auto_finished_thumb.jpg")
async def finished_thumb():
    p = Path(__file__).resolve().parent.parent / "likes_auto_finished_thumb.jpg"
    if p.exists():
        return FileResponse(p, media_type="image/jpeg")
    return Response(status_code=404)


@app.get("/api/studio/config")
async def get_studio_config():
    return {
        "ok": True,
        "engine_url": "https://judicial-sociology-speech-inventory.trycloudflare.com",
        "engine": "likes-auto-native-studio",
        "version": "2.0.0"
    }


@app.get("/rendered_clips/{filename}")
async def get_rendered_clip(filename: str):
    p = Path(__file__).resolve().parent.parent / "rendered_clips" / filename
    if p.exists():
        media_type = "image/jpeg" if filename.endswith((".jpg", ".jpeg")) else "video/mp4"
        return FileResponse(p, media_type=media_type)
    return Response(status_code=404)


@app.post("/api/studio/render")
async def studio_render_api(
    video: UploadFile = File(...),
    product_details: str = Form(""),
    voice: str = Form("Kore"),
    font: str = Form("mitr"),
    music: bool = Form(True),
    bgm_track: str = Form("bgm1"),
    sfx_choice: str = Form("auto"),
    audio_mode: str = Form("dub"),
    sub_color: str = Form("#ffffff"),
    sub_border: str = Form("#000000"),
    sub_scale: int = Form(100),
    sub_pos_y: int = Form(75),
    presenter: UploadFile = File(None),
    presenter_corner: str = Form("bottom_right"),
    presenter_size: int = Form(220),
    thumb_style: str = Form("creator_viral"),
    api_key: str = Form("")
):
    from studio_engine import process_studio_render
    video_bytes = await video.read()
    presenter_bytes = None
    presenter_filename = ""
    if presenter and presenter.filename:
        try:
            presenter_bytes = await presenter.read()
            presenter_filename = presenter.filename
        except Exception:
            pass

    try:
        res = await asyncio.to_thread(
            process_studio_render,
            video_bytes=video_bytes,
            product_details=product_details,
            voice=voice,
            font=font,
            music=music,
            bgm_track=bgm_track,
            sfx_choice=sfx_choice,
            audio_mode=audio_mode,
            sub_color=sub_color,
            sub_border=sub_border,
            sub_scale=sub_scale,
            sub_pos_y=sub_pos_y,
            presenter_bytes=presenter_bytes,
            presenter_filename=presenter_filename,
            presenter_corner=presenter_corner,
            presenter_size=presenter_size,
            api_key=api_key,
            thumb_style=thumb_style
        )
        return JSONResponse(res)
    except Exception as e:
        import traceback
        traceback.print_exc()
        return JSONResponse({"ok": False, "error": str(e)}, status_code=500)




