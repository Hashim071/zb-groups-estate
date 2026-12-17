#!/usr/bin/env bash
set -e

# Render dynamic PORT agar set ho to Apache port adjust karein
if [ -n "$PORT" ]; then
    sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf
fi

php artisan storage:link --force || true
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Database migrations run karein
php artisan migrate --force || true

exec apache2-foreground
