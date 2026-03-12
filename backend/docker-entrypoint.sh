#!/bin/sh
set -e

# Ensure writable Laravel directories exist when running as non-root user.
mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache || true
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache || true

# Install or UPDATE composer dependencies
echo "Starting composer..."
composer update --no-interaction --optimize-autoloader

# Copy .env if it doesn't exist
if [ ! -f "/var/www/html/.env" ]; then
    echo "Copying .env.example to .env..."
    cp /var/www/html/.env.example /var/www/html/.env
    php artisan key:generate --no-interaction
fi

# Run database migrations
echo "Running migrations..."
php artisan migrate --force


exec php-fpm
