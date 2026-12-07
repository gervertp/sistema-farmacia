#!/usr/bin/env bash
set -e

cd /var/www

# Create .env from .env.example if missing
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Install PHP dependencies if vendor is missing (e.g. fresh git clone)
if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Generate APP_KEY if empty
if [ -f .env ] && grep -qE '^APP_KEY=[[:space:]]*$' .env; then
    php artisan key:generate --force --no-interaction
fi

# Build frontend assets if Vite manifest is missing
if [ ! -f public/build/manifest.json ] && [ -f package.json ]; then
    npm install --no-audit --no-fund
    npm run build
fi

# Ensure storage link and writable directories
if [ ! -L public/storage ] && [ ! -d public/storage ]; then
    php artisan storage:link --no-interaction || true
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache || true

exec "$@"
