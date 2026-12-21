#!/usr/bin/env bash
set -e

PORT="${PORT:-7860}"

# Jika sertifikat CA Aiven diberikan via env DB_SSL_CA_PEM, tulis ke file sementara
if [ -n "${DB_SSL_CA_PEM:-}" ]; then
    printf "%b\n" "$DB_SSL_CA_PEM" > /tmp/aiven-ca.pem
    export MYSQL_ATTR_SSL_CA=/tmp/aiven-ca.pem
fi

# Sesuaikan port Apache dengan env PORT (default 7860 untuk Hugging Face Spaces)
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Pastikan direktori storage & permissions siap
mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# Buat symlink storage/app/public -> public/storage
php artisan storage:link || true

# Jalankan migrasi & cache konfigurasi produksi
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
