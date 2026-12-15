import ftplib
import io
import os
from pathlib import Path

HOST = "165.101.65.6"
USER = "likesaut"
PW = os.environ["HOST_PW"]
REMOTE_ROOT = "/domains/likes-auto.com/py-app"
LOCAL_ROOT = Path(__file__).resolve().parent


def ensure_dir(ftp: ftplib.FTP, remote_dir: str, created: set[str]):
    if remote_dir in created:
        return
    parts = [p for p in remote_dir.split("/") if p]
    cur = ""
    for p in parts:
        cur += "/" + p
        if cur in created:
            continue
        try:
            ftp.mkd(cur)
        except ftplib.error_perm:
            pass
        created.add(cur)


def upload_file(ftp: ftplib.FTP, local_path: Path, remote_path: str, created: set[str]):
    parent = remote_path.rsplit("/", 1)[0]
    ensure_dir(ftp, parent, created)
    with open(local_path, "rb") as fh:
        ftp.storbinary(f"STOR {remote_path}", fh)


def main():
    ftp = ftplib.FTP(HOST, timeout=30)
    ftp.login(USER, PW)
    created: set[str] = set()
    ensure_dir(ftp, REMOTE_ROOT, created)
    ensure_dir(ftp, REMOTE_ROOT + "/data", created)
    ensure_dir(ftp, REMOTE_ROOT + "/static/uploads/slips", created)

    count = 0
    # 1. Top-level .py files (skip local _* dev scripts) + requirements-visperhost.txt
    for f in sorted(LOCAL_ROOT.iterdir()):
        if f.is_file():
            if (f.suffix == ".py" and not f.name.startswith("_")) or f.name == "requirements-visperhost.txt":
                upload_file(ftp, f, f"{REMOTE_ROOT}/{f.name}", created)
                count += 1
    print(f"Uploaded {count} top-level files.")

    # 2. templates/ and static/ (skip uploads/ and huge media)
    sub_count = 0
    for sub in ("templates", "static"):
        sub_dir = LOCAL_ROOT / sub
        if not sub_dir.is_dir():
            continue
        for f in sorted(sub_dir.rglob("*")):
            if not f.is_file():
                continue
            rel = f.relative_to(LOCAL_ROOT).as_posix()
            if "/uploads/" in rel or f.suffix.lower() in {".mp4", ".wav", ".db", ".zip"}:
                continue
            upload_file(ftp, f, f"{REMOTE_ROOT}/{rel}", created)
            sub_count += 1
    print(f"Uploaded {sub_count} template/static files.")

    # 3. Upload .env configured for Visperhost direct shared SQLite DB
    # Never push local dev ADMIN_PASS / ADMIN_SALT so live DB hashes stay untouched!
    env_lines = []
    local_env = LOCAL_ROOT / ".env"
    if local_env.is_file():
        for ln in local_env.read_text(encoding="utf-8", errors="ignore").splitlines():
            s = ln.strip()
            if not s or s.startswith("#") or "=" not in s:
                continue
            k = s.split("=", 1)[0].strip()
            if k in ("ADMIN_PASS", "ADMIN_SALT", "LA_DB_PATH", "LA_LOCAL_DB_MODE"):
                continue
            env_lines.append(s)
    env_lines.append("LA_DB_PATH=/home/likesaut/domains/likes-auto.com/public_html/.la-db-restore-latest.db")
    env_lines.append("LA_LOCAL_DB_MODE=1")
    env_bytes = ("\n".join(env_lines) + "\n").encode("utf-8")
    ftp.storbinary(f"STOR {REMOTE_ROOT}/.env", io.BytesIO(env_bytes))
    print("Uploaded .env with shared Visperhost SQLite DB_PATH.")

    ftp.quit()
    print(f"DONE: Uploaded {count + sub_count + 1} files to {REMOTE_ROOT}")


if __name__ == "__main__":
    main()
