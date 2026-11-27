#!/bin/bash
set -e

# Use Render's PORT environment variable, default to 80
PORT=${PORT:-80}

# Configure Apache to listen on Render's assigned port
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Cache config and routes for production
php artisan config:cache 2>/dev/null || true
php artisan route:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

# Run migrations (safe to run multiple times)
php artisan migrate --force 2>/dev/null || true

# Start Apache
exec apache2-foreground
