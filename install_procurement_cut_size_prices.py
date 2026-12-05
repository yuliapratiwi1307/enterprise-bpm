#!/usr/bin/env python3
from pathlib import Path
from datetime import datetime
import hashlib, shutil, subprocess, sys

ROOT = Path.cwd()
TARGET = ROOT / "resources/views/sjr/procurement-handover.blade.php"
SOURCE = ROOT / "procurement-handover.blade.php.updated"
EXPECTED_TARGET_SHA256 = "cb16c7c4a7f1d03cb3397c380e906d9adf4b637f13f05a6d6d3cd15bbbee97b7"
EXPECTED_SOURCE_SHA256 = "baf66b48c15385d576ec84d1b2fb3c01b0449832920e6a707696a76ff115c9e4"

def sha(path):
    h = hashlib.sha256()
    with path.open("rb") as f:
        for chunk in iter(lambda: f.read(1024 * 1024), b""):
            h.update(chunk)
    return h.hexdigest()

def stop(message):
    print("BATAL AMAN:", message, file=sys.stderr)
    raise SystemExit(1)

if not TARGET.is_file() or not SOURCE.is_file():
    stop("File target atau file .updated tidak ditemukan. Tidak ada perubahan.")
if sha(TARGET) != EXPECTED_TARGET_SHA256:
    stop("SHA-256 target berbeda dari versi instalasi sebelumnya. Tidak ada perubahan.")
if sha(SOURCE) != EXPECTED_SOURCE_SHA256:
    stop("SHA-256 file patch tidak cocok. Tidak ada perubahan.")

backup = TARGET.with_name(TARGET.name + ".bak_" + datetime.now().strftime("%Y%m%d_%H%M%S"))
shutil.copy2(TARGET, backup)
try:
    shutil.copy2(SOURCE, TARGET)
    if sha(TARGET) != EXPECTED_SOURCE_SHA256:
        raise RuntimeError("Verifikasi SHA-256 setelah pemasangan gagal.")
    clear = subprocess.run(["php", "artisan", "view:clear"], cwd=ROOT)
    if clear.returncode:
        raise RuntimeError("php artisan view:clear gagal.")
    cache = subprocess.run(["php", "artisan", "view:cache"], cwd=ROOT)
    if cache.returncode:
        raise RuntimeError("php artisan view:cache gagal.")
except Exception as exc:
    shutil.copy2(backup, TARGET)
    subprocess.run(["php", "artisan", "view:clear"], cwd=ROOT)
    stop(f"Instalasi gagal; file asli dipulihkan dari backup. Detail: {exc}")

print("INSTALASI BERHASIL")
print("Backup:", backup)
print("SHA-256:", EXPECTED_SOURCE_SHA256)
print("Tabel ukuran kini selebar dua kolom pertama; area kanan disisakan untuk Update Harga Material.")
