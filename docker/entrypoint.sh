#!/bin/bash
set -e

composer install --no-interaction --optimize-autoloader

if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

echo "Waiting for PostgreSQL..."
until php -r "new PDO('pgsql:host=db;port=5432;dbname=laravel', 'laravel', 'secret');" 2>/dev/null; do
    sleep 1
done
echo "PostgreSQL is ready."

php artisan migrate --force
php artisan serve --host=0.0.0.0 --port=8000
