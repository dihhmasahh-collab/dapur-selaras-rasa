#!/usr/bin/env bash
# Menjalankan perintah Artisan terhadap database MySQL online (.env.production).
# Pemakaian:
#   bash scripts/prod-db.sh test
#   bash scripts/prod-db.sh migrate
#   bash scripts/prod-db.sh seed-admin
#   bash scripts/prod-db.sh artisan "migrate:status"
set -euo pipefail

cd "$(dirname "$0")/.."

if [ ! -f .env.production ]; then
  echo "ERROR: .env.production belum ada. Buat dulu berisi kredensial database online." >&2
  exit 1
fi

# Cari binary PHP (XAMPP di Windows, atau php di PATH)
PHP_BIN="${PHP_BIN:-}"
if [ -z "$PHP_BIN" ]; then
  if [ -x "C:/xampp/php/php.exe" ]; then
    PHP_BIN="C:/xampp/php/php.exe"
  else
    PHP_BIN="$(command -v php || true)"
  fi
fi
[ -n "$PHP_BIN" ] || { echo "ERROR: php tidak ditemukan. Set PHP_BIN." >&2; exit 1; }

# Baca .env.production ke environment (abaikan komentar dan baris kosong)
while IFS= read -r line || [ -n "$line" ]; do
  case "$line" in
    ''|'#'*) continue ;;
  esac
  key="${line%%=*}"
  val="${line#*=}"
  val="${val%\"}"; val="${val#\"}"
  export "$key=$val"
done < .env.production

export APP_ENV=production

# Path CA di .env.production menunjuk ke dalam container (/app/...), bukan lokal.
# Untuk eksekusi dari komputer ini, arahkan ke salinan lokal docker/certs/ca.pem.
if [ -f docker/certs/ca.pem ]; then
  export MYSQL_ATTR_SSL_CA="$(pwd -W 2>/dev/null || pwd)/docker/certs/ca.pem"
else
  unset MYSQL_ATTR_SSL_CA || true
fi

cmd="${1:-test}"
case "$cmd" in
  test)
    "$PHP_BIN" artisan db:show --counts
    ;;
  migrate)
    "$PHP_BIN" artisan migrate --force
    ;;
  seed-admin)
    "$PHP_BIN" artisan db:seed --class=AdminUserSeeder --force
    ;;
  seed)
    # Urutan sesuai catatan deploy; CustomerDemoSeeder sengaja tidak dijalankan.
    "$PHP_BIN" artisan db:seed --class=SettingSeeder --force
    "$PHP_BIN" artisan db:seed --class=CategorySeeder --force
    "$PHP_BIN" artisan db:seed --class=ProductSeeder --force
    "$PHP_BIN" artisan db:seed --class=ProductImageSeeder --force
    "$PHP_BIN" artisan db:seed --class=DeliveryAreaSeeder --force
    "$PHP_BIN" artisan db:seed --class=VoucherSeeder --force
    "$PHP_BIN" artisan db:seed --class=BankAccountSeeder --force
    "$PHP_BIN" artisan db:seed --class=FaqSeeder --force
    "$PHP_BIN" artisan db:seed --class=GallerySeeder --force
    "$PHP_BIN" artisan db:seed --class=AdminUserSeeder --force
    ;;
  artisan)
    shift
    # shellcheck disable=SC2068
    "$PHP_BIN" artisan $@
    ;;
  *)
    echo "Perintah tidak dikenal: $cmd" >&2
    echo "Gunakan: test | migrate | seed-admin | artisan \"<perintah>\"" >&2
    exit 1
    ;;
esac
