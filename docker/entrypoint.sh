#!/bin/sh
set -e
cd /var/www/html

mkdir -p storage/app storage/logs storage/framework/cache/data storage/framework/sessions \
    storage/framework/views public/uploads

# Without an APP_KEY from outside, create one and keep it in the storage volume.
if [ -z "$APP_KEY" ]; then
    [ -s storage/app/app.key ] || php artisan key:generate --show > storage/app/app.key
    chmod 600 storage/app/app.key
    APP_KEY=$(cat storage/app/app.key)
    export APP_KEY
fi

php artisan migrate --force

# Demo data goes only into an empty database. The seeder refuses production.
if [ "$SEED_DEMO" = "true" ]; then
    users=$(php artisan tinker --execute='echo Illuminate\Support\Facades\DB::table("users")->count();' | tr -dc '0-9')
    if [ "$users" = "0" ]; then
        php artisan db:seed --force
    fi
fi

php artisan optimize
chown -R www-data:www-data storage bootstrap/cache public/uploads
exec "$@"
