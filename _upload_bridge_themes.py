"""Upload themes_card.php, la.php, and db-put.php directly to Visperhost public_html via FTP."""
import os
from ftplib import FTP
from pathlib import Path

HOST = os.environ.get("FTP_HOST", "165.101.65.6")
USER = os.environ.get("FTP_USER", "likesaut")
PW = os.environ.get("HOST_PW") or os.environ.get("FTP_PW")
REMOTE = "/" + os.environ.get("FTP_REMOTE", "domains/likes-auto.com/public_html").strip("/")

BRIDGE = Path(__file__).resolve().parent / "hosting" / "bridge"
FILES = [
    "themes_card.php",
    "dashboard_card.php",
    "clients_card.php",
    "orders_card.php",
    "payments_card.php",
    "services_curator_bar.php",
    "backups_card.php",
    "catalog_curator.php",
    "slip_norm.php",
    "la.php",
    "db-put.php",
    "ping.php",
]


def main():
    if not PW:
        raise SystemExit("กรุณาตั้งค่า $env:HOST_PW ก่อนรันสคริปต์นี้")
    ftp = FTP()
    ftp.connect(HOST, 21, timeout=60)
    ftp.login(USER, PW)
    for name in FILES:
        local = BRIDGE / name
        remote = f"{REMOTE}/{name}"
        with local.open("rb") as f:
            ftp.storbinary("STOR " + remote, f)
        print(f"Uploaded {name} ({local.stat().st_size} bytes) -> {remote}")
    ftp.quit()
    print("DONE: All bridge theme files uploaded successfully!")


if __name__ == "__main__":
    main()
