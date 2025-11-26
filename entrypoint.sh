#!/bin/sh
set -e

echo "Running migrations..."
php artisan migrate --force || echo "Migration failed, continuing..."

echo "Starting Laravel server..."
exec php artisan serve --host=0.0.0.0 --port=8000
