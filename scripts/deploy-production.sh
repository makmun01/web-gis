#!/usr/bin/env bash
set -euo pipefail

echo "=== Deploy & Optimasi Production JUMIANG GIS ==="

composer install --no-dev --optimize-autoloader --no-interaction
php artisan jumiang:backup
php artisan migrate --force
php artisan storage:link || true

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chmod -R 775 storage bootstrap/cache

echo "=== Optimasi Production Selesai ==="
