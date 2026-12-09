#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/app/public storage/app/private storage/logs \
    storage/framework/cache/data storage/framework/sessions storage/framework/views

chown -R www-data:www-data storage bootstrap/cache

exec "$@"