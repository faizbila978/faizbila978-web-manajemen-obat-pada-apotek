# ---------- Tahap 1: build aset (hanya jika proyek memakai Vite/npm) ----------
FROM node:20-slim AS assets
WORKDIR /app
COPY . .
RUN if [ -f package.json ]; then (npm ci || npm install) && npm run build --if-present; fi

# ---------- Tahap 2: aplikasi Laravel ----------
FROM php:8.4-cli
COPY --from=ghcr.io/mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN apt-get update && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/* \
    && install-php-extensions pdo_mysql mbstring zip gd bcmath intl exif pcntl
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .
COPY --from=assets /app/public/build /app/public/build
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 777 storage bootstrap/cache \
    && chmod +x docker-start.sh

ENV PHP_CLI_SERVER_WORKERS=4
CMD ["./docker-start.sh"]
