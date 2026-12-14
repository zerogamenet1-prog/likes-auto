"""Download a verified SQLite backup of likes-auto.com from Visperhost to local PC backups/."""
import os
import shutil
import sqlite3
from datetime import datetime
from ftplib import FTP
from pathlib import Path

HOST = os.environ.get("FTP_HOST", "165.101.65.6")
USER = os.environ.get("FTP_USER", "likesaut")
PW = os.environ.get("HOST_PW") or os.environ.get("FTP_PW")
REMOTE_DIR = "/" + os.environ.get("FTP_REMOTE", "domains/likes-auto.com/public_html").strip("/")

OUT_DIR = Path(__file__).resolve().parent.parent / "backups"


def main():
    if not PW:
        raise SystemExit("Please set $env:HOST_PW before running this backup script.")
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    stamp = datetime.now().strftime("%Y%m%d_%H%M")
    dated = OUT_DIR / f"likes-auto-{stamp}.db"
    latest = OUT_DIR / "likes-auto-latest.db"

    ftp = FTP(HOST, timeout=30)
    ftp.login(USER, PW)
    ftp.cwd(REMOTE_DIR)
    with dated.open("wb") as f:
        ftp.retrbinary("RETR .la-db-restore-latest.db", f.write)
    ftp.quit()

    con = sqlite3.connect(str(dated))
    chk = con.execute("PRAGMA integrity_check").fetchone()[0]
    counts = {
        t: con.execute(f"SELECT COUNT(*) FROM {t}").fetchone()[0]
        for t in ("services", "clients", "orders", "payments", "tickets")
    }
    con.close()
    if chk != "ok":
        raise SystemExit(f"Integrity check failed: {chk}")

    shutil.copy2(dated, latest)
    print(f"OK: Saved {dated} ({dated.stat().st_size:,} bytes) | {counts}")


if __name__ == "__main__":
    main()
