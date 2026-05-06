#!/bin/bash
set -e

mkdir -p /var/run/php
chown -R www-data:www-data /var/run/php

cd /var/www/html

if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    echo "[entrypoint] Creating .env from .env.example..."
    cp .env.example .env
fi

if [ -f "composer.json" ] && [ ! -f "vendor/autoload.php" ]; then
    echo "[entrypoint] Installing composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
    chown -R www-data:www-data vendor
fi

if [ -f ".env" ] && ! grep -qE '^APP_KEY=.+' .env; then
    echo "[entrypoint] Generating APP_KEY..."
    php artisan key:generate --force
fi

if [ -f "package.json" ] && [ ! -d "node_modules/.bin" ]; then
    echo "[entrypoint] Installing npm dependencies..."
    npm install --no-audit --no-fund
    chown -R www-data:www-data node_modules
fi

if [ -f "package.json" ] && [ ! -d "public/build" ]; then
    echo "[entrypoint] Building frontend assets..."
    npm run build
fi

for dir in /var/www/html/storage /var/www/html/bootstrap/cache; do
    if [ -d "$dir" ]; then
        chown -R www-data:www-data "$dir" 2>/dev/null || true
        chmod -R ug+rwX "$dir" 2>/dev/null || true
    fi
done

php-fpm -D

exec nginx -g "daemon off;"
