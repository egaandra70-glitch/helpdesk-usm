#!/bin/sh
set -eu

cd /app
port="${PORT:-8080}"
sed -i "s/^Listen [0-9][0-9]*$/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9][0-9]*>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/app/public storage/app/private storage/framework/cache/data \
    storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

if [ "${DB_CONNECTION:-sqlite}" = sqlite ]; then
    database="${DB_DATABASE:-/app/storage/app/database.sqlite}"
    mkdir -p "$(dirname "$database")"
    touch "$database"
fi

php artisan config:clear
php artisan migrate --force
if [ ! -L public/storage ]; then
    php artisan storage:link
fi

chown -R www-data:www-data storage bootstrap/cache
# PHP's Apache module requires prefork. Ensure there is only one MPM.
rm -f /etc/apache2/mods-enabled/mpm_event.load /etc/apache2/mods-enabled/mpm_event.conf \
    /etc/apache2/mods-enabled/mpm_worker.load /etc/apache2/mods-enabled/mpm_worker.conf
a2enmod mpm_prefork
apache2ctl -t
exec apache2-foreground
