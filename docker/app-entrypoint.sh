#!/usr/bin/env bash
set -e

mkdir -p /var/www/storage/app/public/displays

if [ "$(id -u 2>/dev/null || echo 1)" = "0" ]; then
  chown -R "${UID:-www-data}:${GID:-www-data}" /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
fi

find /var/www/storage -type d -exec chmod 775 {} + 2>/dev/null || true
find /var/www/storage -type f -exec chmod 644 {} + 2>/dev/null || true
find /var/www/bootstrap/cache -type d -exec chmod 775 {} + 2>/dev/null || true
find /var/www/bootstrap/cache -type f -exec chmod 644 {} + 2>/dev/null || true

# Install dependencies first
echo "Installing dependencies..."
composer install --no-interaction --no-progress

# Then generate keys and run other artisan commands
if [ -f .env ]; then
    if ! grep -q "^APP_KEY=" .env || grep -q "^APP_KEY=$" .env; then
        echo "Generating application key..."
        php artisan key:generate --force
    fi

    if ! grep -q "^JWT_SECRET=" .env || grep -q "^JWT_SECRET=$" .env; then
        echo "Generating JWT secret..."
        php artisan jwt:secret --force
    fi
fi

DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-3306}"

printf "Waiting for database at %s:%s " "$DB_HOST" "$DB_PORT"
until bash -c "cat < /dev/null > /dev/tcp/$DB_HOST/$DB_PORT" 2>/dev/null; do
  printf '.'
  sleep 1
done
echo " OK"

if [ -f /var/www/artisan ]; then
  echo "Running migrations..."
  php /var/www/artisan migrate --force || true
  echo "Running db:seed..."
  php /var/www/artisan db:seed --force || true
fi

exec "$@"
