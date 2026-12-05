#!/bin/sh
set -eu
cd /var/www/namspe
PORT="${PORT:-10000}"
case "$PORT" in *[!0-9]*|'') echo "Invalid port" >&2; exit 1;; esac
ROOT=/opt/namspe-setup
if [ "${NAMSPE_ENABLE_BACKEND:-false}" = true ]; then
  : "${APP_KEY:?Set a stable Laravel encryption key in hosting secrets}"
  : "${APP_URL:?Set the HTTPS application URL}"
  : "${DB_HOST:?Configure persistent MySQL host}"
  : "${DB_DATABASE:?Configure persistent MySQL database}"
  : "${DB_USERNAME:?Configure MySQL username}"
  : "${DB_PASSWORD:?Configure MySQL password}"
  : "${GATEWAY_VERIFICATION_NODE_ID:?Set a unique verification node ID}"
  case "$APP_URL" in https://*) ;; *) echo "HTTPS application URL required" >&2; exit 1;; esac
  [ "${DB_CONNECTION:-mysql}" = mysql ] || { echo "MySQL required" >&2; exit 1; }
  touch .env
  chown www-data:www-data .env
  chmod 600 .env
  su -s /bin/sh www-data -c 'php artisan config:clear && php artisan migrate --force && php artisan namspe:bootstrap && php artisan view:cache'
  ROOT=/var/www/namspe/public
  case "${NAMSPE_ROLE:-web}" in
    worker) exec su -s /bin/sh www-data -c 'php artisan queue:work --sleep=3 --tries=3 --timeout=90' ;;
    scheduler) exec su -s /bin/sh www-data -c 'php artisan schedule:work' ;;
    web) ;;
    *) echo "Invalid role" >&2; exit 1;;
  esac
fi
printf 'Listen %s\n' "$PORT" > /etc/apache2/ports.conf
cat > /etc/apache2/sites-available/000-default.conf <<EOF
<VirtualHost *:$PORT>
    DocumentRoot $ROOT
    ServerName localhost
    <Directory $ROOT>
        Options -Indexes
        AllowOverride All
        Require all granted
    </Directory>
    Header always set X-Content-Type-Options "nosniff"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    ErrorLog /proc/self/fd/2
    CustomLog /proc/self/fd/1 combined
</VirtualHost>
EOF
exec apache2-foreground
