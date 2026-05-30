#!/bin/sh
set -e

# === Auto-generate security keys if not set ===
if [ -z "${COOKIE_VALIDATION_KEY:-}" ]; then
    COOKIE_VALIDATION_KEY=$(php -r "echo bin2hex(random_bytes(16));" 2>/dev/null || echo "auto_$(date +%s)_$(hostname)")
    export COOKIE_VALIDATION_KEY
    echo "Generated COOKIE_VALIDATION_KEY (frontend)"
fi

if [ -z "${BACKEND_COOKIE_VALIDATION_KEY:-}" ]; then
    BACKEND_COOKIE_VALIDATION_KEY=$(php -r "echo bin2hex(random_bytes(16));" 2>/dev/null || echo "auto_backend_$(date +%s)_$(hostname)")
    export BACKEND_COOKIE_VALIDATION_KEY
    echo "Generated BACKEND_COOKIE_VALIDATION_KEY (backend)"
fi

# === Wait for MySQL ===
if [ -n "${DB_HOST:-}" ] || getent hosts mysql >/dev/null 2>&1; then
    echo "Waiting for MySQL to be ready..."
    DB_HOST_VAL="${DB_HOST:-mysql}"
    for i in $(seq 1 30); do
        if php -r "try { new PDO('mysql:host=${DB_HOST_VAL};dbname=${MYSQL_DATABASE:-yii2advanced}', '${DB_USERNAME:-yii2advanced}', '${DB_PASSWORD:-secret}'); echo 'OK'; } catch(Exception \$e) {}" 2>/dev/null | grep -q OK; then
            echo "MySQL is ready!"
            break
        fi
        echo "  ...waiting (${i}/30)"
        sleep 2
    done
fi

# === Apply migrations (optional, controlled by env) ===
if [ "${APPLY_MIGRATIONS:-false}" = "true" ]; then
    echo "Applying database migrations..."
    php yii migrate --interactive=0 || echo "WARNING: Migrations failed, continuing..."
fi

# === Cleanup on exit ===
cleanup() {
    echo "Shutting down php-fpm..."
    kill -QUIT "$PHP_FPM_PID" 2>/dev/null || true
    wait "$PHP_FPM_PID" 2>/dev/null || true
    echo "php-fpm stopped."
}
trap cleanup EXIT INT TERM

# === Start php-fpm in foreground (not daemonized) ===
php-fpm --nodaemonize &
PHP_FPM_PID=$!

# Verify php-fpm started
sleep 1
if ! kill -0 "$PHP_FPM_PID" 2>/dev/null; then
    echo "ERROR: php-fpm failed to start"
    exit 1
fi

echo "php-fpm started (PID $PHP_FPM_PID). Starting nginx..."
exec nginx -g 'daemon off;'
