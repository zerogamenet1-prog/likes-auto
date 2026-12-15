from app import app as _fastapi_app


async def app(scope, receive, send):
    """ASGI wrapper supporting both direct root and /_py/* Nginx Unit route."""
    if scope.get("type") in ("http", "websocket"):
        p = scope.get("path") or ""
        if p == "/_py" or p.startswith("/_py/"):
            scope = dict(scope)
            scope["path"] = p[4:] or "/"
            rp = scope.get("raw_path")
            if isinstance(rp, (bytes, bytearray)):
                rp_b = bytes(rp)
                if rp_b == b"/_py" or rp_b.startswith(b"/_py/"):
                    scope["raw_path"] = rp_b[4:] or b"/"
    await _fastapi_app(scope, receive, send)
