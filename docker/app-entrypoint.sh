#!/usr/bin/env bash
set -e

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
