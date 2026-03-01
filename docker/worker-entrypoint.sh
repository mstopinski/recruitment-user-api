#!/bin/bash
set -e

echo "Waiting for app to be ready..."
until curl -sf http://app:8000/up > /dev/null 2>&1; do
    sleep 2
done
echo "App is ready. Starting queue worker."

php artisan queue:work --tries=3
