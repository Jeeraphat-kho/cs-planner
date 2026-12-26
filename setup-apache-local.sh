#!/usr/bin/env bash
# ทำให้ Apache บนเครื่องนี้เสิร์ฟโปรเจกต์นี้ที่ http://localhost/cs-planer/
#
# ปัญหาที่สคริปต์นี้แก้:
#   1) Apache ใช้ DocumentRoot = /var/www/html ซึ่งไม่มีโปรเจกต์อยู่ -> 404
#   2) /home/jeeraphat เป็น 750 ทำให้ user www-data "เดินผ่าน" ไม่ได้
#      (ถ้าแก้แค่ข้อ 1 จะได้ 403 Forbidden แทน)
#
# วิธีใช้:  bash setup-apache-local.sh
# ต้องใส่รหัส sudo เองในเทอร์มินัล (สคริปต์ไม่เก็บรหัสผ่าน)
set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
DOCROOT="/var/www/html"
NAME="cs-planer"          # ชื่อที่ใช้ใน URL: http://localhost/cs-planer/
TARGET="$DOCROOT/$NAME"

if [[ ! -d "$DOCROOT" ]]; then
  echo "ไม่พบ $DOCROOT — Apache บนเครื่องนี้ไม่ได้ใช้ docroot นี้" >&2
  echo "ตรวจด้วย: grep -r DocumentRoot /etc/apache2/sites-enabled/" >&2
  exit 1
fi

if [[ -e "$TARGET" ]]; then
  echo "มี $TARGET อยู่แล้ว — ลบก่อนด้วย:  sudo rm -rf '$TARGET'" >&2
  exit 1
fi

echo "==> 1/3 สร้าง symlink: $TARGET -> $PROJECT_DIR"
sudo ln -s "$PROJECT_DIR" "$TARGET"

# www-data ต้องมีสิทธิ์ x บนทุกโฟลเดอร์แม่เพื่อ traverse ไปถึงโปรเจกต์
echo "==> 2/3 ตรวจสิทธิ์การเข้าถึงโฟลเดอร์แม่"
DIR="$PROJECT_DIR"
MISSING=()
while [[ "$DIR" != "/" ]]; do
  DIR="$(dirname "$DIR")"
  if [[ "$(stat -c '%A' "$DIR" | cut -c10)" != "x" ]]; then
    MISSING+=("$DIR")
  fi
done
if (( ${#MISSING[@]} > 0 )); then
  for d in "${MISSING[@]}"; do
    echo "    +o x  $d"
    sudo chmod o+x "$d"
  done
  echo "    (เพิ่มสิทธิ์ traverse อย่างเดียว ไม่ได้ให้อ่าน/เขียน)"
fi

echo "==> 3/3 reload Apache"
sudo systemctl reload apache2

echo
echo "เสร็จแล้ว ลองเปิด:"
echo "  http://localhost/$NAME/"
echo "  http://localhost/$NAME/haskell-online/"
echo
echo "ถ้ายังไม่ขึ้น ให้ดู log:"
echo "  sudo tail -20 /var/log/apache2/error.log"
