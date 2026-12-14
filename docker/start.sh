#!/bin/sh
# Arranque del contenedor en Render: prepara Laravel, migra la base y levanta Apache.
set -e

# Render genera APP_KEY como base64 sin el prefijo que Laravel espera
case "$APP_KEY" in
    "") echo "Falta la variable APP_KEY" >&2; exit 1 ;;
    base64:*) ;;
    *) export APP_KEY="base64:$APP_KEY" ;;
esac

# Render da la URL pública del servicio; se usa si no se definió APP_URL
export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"

# Render indica el puerto en PORT (10000 por defecto)
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan storage:link --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force
# Los seeders no duplican datos, así que pueden correr en cada arranque
php artisan db:seed --force

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
