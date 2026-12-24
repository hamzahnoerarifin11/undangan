#!/usr/bin/env bash
set -euo pipefail

export PORT="${PORT:-8080}"

# Map DATABASE_URL (Render / Railway / Koyeb / Neon) to Laravel's DB_URL if unset
if [ -z "${DB_URL:-}" ] && [ -n "${DATABASE_URL:-}" ]; then
    export DB_URL="${DATABASE_URL}"
fi

# Auto-detect driver from DB_URL if DB_CONNECTION wasn't explicitly changed
if [ -n "${DB_URL:-}" ] && [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    case "${DB_URL}" in
        postgres://*|postgresql://*) export DB_CONNECTION="pgsql" ;;
        mysql://*|mariadb://*) export DB_CONNECTION="mysql" ;;
    esac
fi

echo "[entrypoint] Rendering Nginx config on port ${PORT}..."
envsubst '${PORT}' < /etc/nginx/http.d/default.conf.template > /etc/nginx/http.d/default.conf

cd /var/www/html

# Ensure writable directories (especially when a persistent volume is mounted)
mkdir -p \
    storage/app/public/uploads/settings \
    storage/app/public/uploads/gallery \
    storage/app/public/uploads/stories \
    storage/app/public/uploads/audio \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-database/database.sqlite}"
    mkdir -p "$(dirname "${DB_FILE}")"
    touch "${DB_FILE}"
    chown www-data:www-data "${DB_FILE}"
fi

# Ensure public storage symlink exists
if [ ! -L public/storage ]; then
    php artisan storage:link --force || true
fi

# Wait for managed database (PostgreSQL / MySQL) to become reachable
if [ "${DB_CONNECTION:-sqlite}" != "sqlite" ]; then
    echo "[entrypoint] Waiting for database connection (${DB_CONNECTION})..."
    MAX_TRIES=30
    COUNT=0
    until php -r '
        $driver = getenv("DB_CONNECTION") ?: "pgsql";
        $url = getenv("DB_URL") ?: getenv("DATABASE_URL");
        try {
            if ($url) {
                $parts = parse_url($url);
                $scheme = strtolower($parts["scheme"] ?? $driver);
                $pdoDriver = in_array($scheme, ["postgres", "postgresql", "pgsql"], true) ? "pgsql" : ($scheme === "mariadb" ? "mysql" : $scheme);
                $host = $parts["host"] ?? "127.0.0.1";
                $port = $parts["port"] ?? ($pdoDriver === "mysql" ? 3306 : 5432);
                $db = ltrim($parts["path"] ?? "", "/");
                $user = isset($parts["user"]) ? urldecode($parts["user"]) : "";
                $pass = isset($parts["pass"]) ? urldecode($parts["pass"]) : "";
                $dsn = "{$pdoDriver}:host={$host};port={$port};dbname={$db}";
                if ($pdoDriver === "pgsql") {
                    parse_str($parts["query"] ?? "", $query);
                    $sslmode = $query["sslmode"] ?? (getenv("DB_SSLMODE") ?: "prefer");
                    $dsn .= ";sslmode={$sslmode}";
                }
                $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 5]);
            } else {
                $pdoDriver = $driver === "mariadb" ? "mysql" : $driver;
                $host = getenv("DB_HOST") ?: "127.0.0.1";
                $port = getenv("DB_PORT") ?: ($pdoDriver === "mysql" ? 3306 : 5432);
                $db = getenv("DB_DATABASE") ?: "laravel";
                $user = getenv("DB_USERNAME") ?: "root";
                $pass = getenv("DB_PASSWORD") ?: "";
                $dsn = "{$pdoDriver}:host={$host};port={$port};dbname={$db}";
                if ($pdoDriver === "pgsql") {
                    $sslmode = getenv("DB_SSLMODE") ?: "prefer";
                    $dsn .= ";sslmode={$sslmode}";
                }
                $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 5]);
            }
            exit(0);
        } catch (Throwable $e) {
            fwrite(STDERR, $e->getMessage() . "\n");
            exit(1);
        }
    '; do
        COUNT=$((COUNT + 1))
        if [ "${COUNT}" -ge "${MAX_TRIES}" ]; then
            echo "[entrypoint] Database failed to respond after ${MAX_TRIES} attempts."
            exit 1
        fi
        sleep 2
    done
    echo "[entrypoint] Database is ready."
fi

echo "[entrypoint] Running package discovery..."
php artisan package:discover --ansi || true

echo "[entrypoint] Running migrations..."
php artisan migrate --force

echo "[entrypoint] Running idempotent seed..."
php artisan db:seed --force || true

echo "[entrypoint] Caching configuration, routes, and views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

echo "[entrypoint] Starting PHP-FPM & Nginx via Supervisor..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
