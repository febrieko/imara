#!/bin/bash
set -e

APP_DIR="/www/wwwroot/imara.mitrapedia.my.id"
cd "$APP_DIR"

echo "==> [1/5] Mengambil update terbaru dari GitHub..."
git pull origin main

echo "==> [2/5] Memasang dependensi Composer (production)..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> [3/5] Menjalankan migrasi database..."
php artisan migrate --force

echo "==> [4/5] Mengoptimalkan cache Laravel..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> [5/5] Mengatur izin folder storage & uploads..."
mkdir -p public/uploads storage/app/private/musafir
chown -R www:www storage bootstrap/cache public/uploads
chmod -R 775 storage bootstrap/cache public/uploads

echo "✓ Deploy IMARA ke https://imara.mitrapedia.my.id selesai!"

