#!/bin/bash

# Wait for MySQL to be ready
until mysqladmin ping -h mysql --silent; do
    echo "Waiting for MySQL to be ready..."
    sleep 2
done

# Generate application key if not set
if [ -z "$APP_KEY" ]; then
    php artisan key:generate
fi

# Run migrations
php artisan migrate --force

# Clear and cache config
php artisan config:cache
php artisan route:cache

# Execute the main command
exec "$@"
