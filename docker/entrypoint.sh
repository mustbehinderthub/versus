#!/bin/sh
set -e

# Run migrations
php artisan migrate --force

# Seed categories (idempotent - only seeds if categories table is empty)
php artisan db:seed --force --class=CategorySeeder 2>/dev/null || true

# Cache config, routes, and views
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Link storage
php artisan storage:link 2>/dev/null || true

# Start supervisor (php-fpm + nginx)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
