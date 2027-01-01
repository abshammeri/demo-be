#!/bin/sh
set -eu
cd /var/www/html

if [ "${DB_CONNECTION:-sqlite}" = sqlite ]; then
    export DB_CONNECTION=sqlite DB_DATABASE="${DB_DATABASE:-/data/database.sqlite}"
    touch "$DB_DATABASE"
fi

# Without APP_KEY, keep a generated one in /data so that restarts do not sign people out.
if [ -z "${APP_KEY:-}" ]; then
    [ -s /data/app.key ] || php artisan key:generate --show > /data/app.key
    APP_KEY=$(cat /data/app.key)
    export APP_KEY
    echo "APP_KEY is not set. Using the one kept in /data/app.key."
fi

# The database may still be starting, so try for about 30 seconds.
n=0
until php artisan migrate --force; do
    n=$((n + 1))
    [ "$n" -lt 10 ] || exit 1
    sleep 3
done

php artisan config:cache
php artisan view:cache
exec docker-php-serversideup-entrypoint "$@"
