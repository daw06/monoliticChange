#!/bin/bash
# Script de arranque del contenedor "app"
set -e
cd /var/www/html

# 1) Carpetas necesarias (los volúmenes pueden llegar vacíos)
mkdir -p storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs storage/app/public \
         bootstrap/cache public/peticiones

# 2) APP_KEY: si no se pasa por variable de entorno se genera una
#    y se guarda en el volumen de storage para que sea persistente.
if [ -z "$APP_KEY" ]; then
    KEYFILE=storage/app/.app_key
    if [ ! -f "$KEYFILE" ]; then
        echo "[entrypoint] Generando APP_KEY..."
        php -r 'echo "base64:".base64_encode(random_bytes(32));' > "$KEYFILE"
    fi
    export APP_KEY="$(cat "$KEYFILE")"
fi

# 3) Esperar a la base de datos y ejecutar migraciones
echo "[entrypoint] Ejecutando migraciones..."
for i in $(seq 1 30); do
    if php artisan migrate --force; then
        break
    fi
    echo "[entrypoint] BD no disponible todavía (intento $i/30)"; sleep 3
done

# 4) Datos iniciales solo si la base de datos está vacía
if [ "${SEED_ON_START:-true}" = "true" ]; then
    USERS=$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n1)
    if [ "$USERS" = "0" ]; then
        echo "[entrypoint] Base de datos vacía: ejecutando seeders..."
        php artisan db:seed --force
    else
        echo "[entrypoint] La base de datos ya tiene datos ($USERS usuarios): no se siembra."
    fi
fi

# 5) Cachés de Laravel y permisos
php artisan optimize
chown -R www-data:www-data storage bootstrap/cache public/peticiones

echo "[entrypoint] Arrancando Apache..."
exec "$@"
