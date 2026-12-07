#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's dynamic $PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage symlink exists
php artisan storage:link --force || true

# Run pending migrations safely
php artisan migrate --force || true

# Optimize Laravel caches for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
