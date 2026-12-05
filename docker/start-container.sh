#!/bin/sh
set -eu

port="${PORT:-80}"

case "$port" in
    ''|*[!0-9]*)
        echo "PORT must be a numeric TCP port." >&2
        exit 1
        ;;
esac

sed -i "s/^Listen 80$/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/@@PORT@@/${port}/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /tmp/laravel/views
chown -R www-data:www-data /tmp/laravel

exec apache2-foreground
