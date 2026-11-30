#!/bin/sh
set -e

cd /var/www/html

mkdir -p /var/sessions assets/img/uploads data
chown -R www-data:www-data /var/sessions assets/img/uploads data

# Railway/Render inyectan el puerto público en PORT.
if [ -n "${PORT:-}" ]; then
  printf 'Listen %s\n' "$PORT" > /etc/apache2/ports.conf
  sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
fi

php deploy/generate-config.php
php deploy/setup-db.php

exec apache2-foreground
