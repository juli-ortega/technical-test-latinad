#!/usr/bin/env bash
set -e

if [ "$(id -u 2>/dev/null || echo 1)" = "0" ]; then
  chown -R "${UID:-www-data}:${GID:-www-data}" /var/www/storage 2>/dev/null || true
fi

mkdir -p /var/www/storage/app/public/exports
chmod -R 775 /var/www/storage/app/public/exports

DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-3306}"

until bash -c "cat < /dev/null > /dev/tcp/$DB_HOST/$DB_PORT" 2>/dev/null; do
  sleep 1
done

exec "$@"
