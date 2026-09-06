#!/bin/sh
set -e

# Wait for database to be ready
echo "Waiting for database..."
for i in $(seq 1 60); do
    if php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); exit(0); } catch (Throwable $e) { exit(1); }' > /dev/null 2>&1; then
        echo "Database ready."
        break
    fi
    echo "Database not ready, retrying ($i)..."
    sleep 2
done

php artisan migrate --force || true
php artisan storage:link || true

exec "$@"