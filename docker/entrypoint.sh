#!/bin/sh
set -e

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data bootstrap/cache database

if [ ! -f .env ]; then
  cp .env.example .env
fi

# Ensure SQLite DB exists and is migrated/seeded for demo
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
  touch database/database.sqlite
fi

if [ -z "${APP_KEY:-}" ]; then
  php artisan key:generate --force
fi

php artisan storage:link || true
php artisan migrate --force --seed || php artisan migrate --force
php artisan config:clear

PORT="${PORT:-8080}"
exec php artisan serve --host=0.0.0.0 --port="$PORT"
