#!/usr/bin/env bash
# Mengirim kredensial DB_* dan MAIL_* dari .env.production ke Environment
# Variables Vercel (Production), lalu verifikasi. Tidak mencetak nilai rahasia.
#
# Pemakaian:
#   bash scripts/vercel-env-push.sh            # kirim env saja
#   bash scripts/vercel-env-push.sh --deploy   # kirim env lalu deploy --prod
set -euo pipefail

cd "$(dirname "$0")/.."

[ -f .env.production ] || { echo "ERROR: .env.production belum ada (lihat .env.production.example)." >&2; exit 1; }

PROJECT="dapur-selaras-rasa"
SCOPE="dimas-54d1"

KEYS_TO_PUSH=(
  DB_CONNECTION DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD MYSQL_ATTR_SSL_CA
  MAIL_MAILER MAIL_SCHEME MAIL_HOST MAIL_PORT MAIL_USERNAME MAIL_PASSWORD MAIL_FROM_ADDRESS MAIL_FROM_NAME
)

get_val() {
  # Ambil nilai dari .env.production apa adanya (tanda kutip dilepas)
  grep -E "^$1=" .env.production | head -1 | cut -d= -f2- | sed -E 's/^"(.*)"$/\1/; s/^'\''(.*)'\''$/\1/'
}

for key in "${KEYS_TO_PUSH[@]}"; do
  val="$(get_val "$key" || true)"
  if [ -z "$val" ]; then
    echo "LEWATI  $key (kosong di .env.production)"
    continue
  fi
  # Hapus nilai lama (kalau ada) supaya bisa diganti
  vercel env rm "$key" production --project "$PROJECT" --scope "$SCOPE" --yes >/dev/null 2>&1 || true
  printf '%s' "$val" | vercel env add "$key" production --project "$PROJECT" --scope "$SCOPE" --yes >/dev/null 2>&1 \
    && echo "OK      $key" || { echo "GAGAL   $key" >&2; exit 1; }
done

echo
echo "=== Env production sekarang ==="
vercel env ls --project "$PROJECT" --scope "$SCOPE" | grep -iE "DB_|MAIL_" || true

if [ "${1:-}" = "--deploy" ]; then
  echo
  echo "=== Deploy ulang production ==="
  vercel --prod --scope "$SCOPE" || exit 1
fi
