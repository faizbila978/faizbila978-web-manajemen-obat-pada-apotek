#!/bin/sh
cd /app
php artisan package:discover --ansi
php artisan storage:link 2>/dev/null || true
php artisan migrate --force || echo "PERINGATAN: migrate gagal, cek variabel DB_*"
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
