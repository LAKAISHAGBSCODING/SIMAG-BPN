#!/bin/sh
# Kunci aplikasi: pakai APP_KEY kalau diisi. Kalau tidak, diturunkan dari DATABASE_URL
# (rahasia dan tetap), jadi tidak perlu diisi manual di Vercel.
if [ -z "$APP_KEY" ]; then
    APP_KEY=$(php -r '$s = getenv("DATABASE_URL"); echo "base64:".base64_encode($s ? hash_hmac("sha256", "simag-bpn-app-key", $s, true) : random_bytes(32));')
    export APP_KEY
fi

# Kalau database belum tersambung, landing page tetap jalan.
php artisan simag:siapkan || echo "Database belum siap, cek DATABASE_URL"

exec "$@"
