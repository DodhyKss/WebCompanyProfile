#!/bin/sh
set -e

# Bound the full wait, including connection attempts, to about two minutes.
echo "Waiting for database (up to 120 seconds)..."
php <<'PHP'
<?php
$deadline = microtime(true) + 120;
$stderr = fopen('php://stderr', 'w');

while (($remaining = $deadline - microtime(true)) > 0) {
    try {
        new PDO(
            'mysql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_DATABASE'),
            getenv('DB_USERNAME'),
            getenv('DB_PASSWORD'),
            [PDO::ATTR_TIMEOUT => min(5, (int) ceil($remaining))],
        );
        echo "Database ready.\n";
        exit(0);
    } catch (PDOException $exception) {
        // Codes identify connection/authentication errors without exposing credentials.
        fprintf(
            $stderr,
            "Database not ready (SQLSTATE %s, code %s); retrying...\n",
            $exception->errorInfo[0] ?? $exception->getCode(),
            $exception->errorInfo[1] ?? 'unknown',
        );
    }

    usleep((int) (min(2, max(0, $deadline - microtime(true))) * 1_000_000));
}

fwrite($stderr, "Database did not become ready within 120 seconds. Check the database host, port, and credentials.\n");
exit(1);
PHP

php artisan migrate --force

if [ ! -L public/storage ] || [ ! -d public/storage ]; then
    php artisan storage:link
fi

exec "$@"
