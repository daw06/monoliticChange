# CHANGE.ORG – Despliegue con Docker (aplicación monolítica Laravel)

Despliegue de la versión **monolítica** de CHANGE.ORG (Laravel 12 con frontend Blade + Vite/Tailwind)
mediante **Docker** y **Docker Compose**. No hace falta instalar Apache, PHP, MySQL, Node.js ni Composer
en el equipo anfitrión: todo se ejecuta en contenedores.

Autor: Diego Hernáez Fernández – Despliegue de Aplicaciones Web (2º DAW)

## Arquitectura

| Servicio     | Imagen                         | Puerto host | Función |
|--------------|--------------------------------|-------------|---------|
| `app`        | `changeorg-app:1.0` (propia, base `php:8.3-apache`) | 8080 | Apache + PHP 8.3 sirviendo `public/` de Laravel |
| `db`         | `mysql:8.4`                    | (no expuesto) | Base de datos MySQL |
| `phpmyadmin` | `phpmyadmin:5`                 | 8081 | Administración web de la BD (opcional) |

- Red interna `backend` (bridge): `app` se conecta a MySQL por el nombre de servicio `db`.
- Volúmenes con nombre: `db_data` (datos MySQL), `app_storage` (`storage/` de Laravel: logs, sesiones,
  APP_KEY generada) y `uploads` (`public/peticiones`, imágenes subidas por los usuarios).
- **Node.js 26** y **Composer 2.11** solo se usan en etapas de construcción del `Dockerfile`
  (multi-stage): no quedan como servicios en ejecución.

```
Navegador ──► :8080 ──► [app: Apache + PHP 8.3 + Laravel] ──(red backend)──► [db: MySQL 8.4]
                                                                     ▲
Navegador ──► :8081 ──► [phpmyadmin] ────────────────────────────────┘
```

## Estructura de archivos del despliegue

```
Dockerfile                      Imagen de la app (multi-stage: composer -> node -> php:8.3-apache)
compose.yaml                    Servicios, red, volúmenes y healthchecks
.dockerignore                   Excluye vendor, node_modules, .env, etc. del contexto
.env.example                    Variables de ejemplo (sin contraseñas reales)
docker/apache/000-default.conf  VirtualHost con DocumentRoot en /var/www/html/public
docker/php/php.ini              Ajustes de PHP (subidas, OPcache, zona horaria)
docker/entrypoint.sh            Arranque: APP_KEY, migraciones, seeders, cachés
pruebas/pruebas.ps1             Script de pruebas de funcionamiento
```

## Requisitos

- Docker Desktop (o Docker Engine) con Docker Compose v2 o superior.
- Puertos 8080 y 8081 libres (se pueden cambiar con `APP_PORT` y `PMA_PORT`).

## Puesta en marcha

```bash
# 1. Copiar las variables de entorno y cambiar las contraseñas
cp .env.example .env          # en Windows: copy .env.example .env
#    Editar MYSQL_PASSWORD y MYSQL_ROOT_PASSWORD en .env

# 2. Construir la imagen y levantar los servicios
docker compose up -d --build

# 3. Ver el estado (app y db deben aparecer "healthy")
docker compose ps
```

Al arrancar, el contenedor `app` ejecuta automáticamente (`docker/entrypoint.sh`):
1. Genera una `APP_KEY` si no se ha indicado y la guarda en el volumen `app_storage`.
2. Espera a MySQL y ejecuta `php artisan migrate --force`.
3. Si la base de datos está vacía, ejecuta los seeders (usuario de prueba, categorías y peticiones).
4. Genera las cachés de Laravel (`php artisan optimize`) y arranca Apache.

## Acceso

- Aplicación: <http://localhost:8080>
- Health check de Laravel: <http://localhost:8080/up>
- phpMyAdmin: <http://localhost:8081> (usuario y contraseña de `MYSQL_USER` / `MYSQL_PASSWORD`)
- Usuario de prueba creado por el seeder: `test@example.com` / `password`

## Pruebas

```powershell
# Windows (PowerShell)
powershell -ExecutionPolicy Bypass -File pruebas\pruebas.ps1
```

Pruebas manuales equivalentes:

```bash
curl -i http://localhost:8080/up                                      # 200
curl -i -H "Accept: application/json" http://localhost:8080/api/user  # 401 JSON (API Sanctum)
docker compose exec app php artisan migrate:status                    # comunicación app -> db
docker compose logs app                                               # logs sin errores

# Persistencia: se borran los contenedores pero NO los volúmenes
docker compose down
docker compose up -d
```

## Comandos útiles

| Acción | Comando |
|--------|---------|
| Parar y borrar contenedores (conserva datos) | `docker compose down` |
| Borrar también los volúmenes (¡se pierden los datos!) | `docker compose down -v` |
| Logs en directo | `docker compose logs -f app` |
| Artisan dentro del contenedor | `docker compose exec app php artisan <comando>` |
| Consola MySQL | `docker compose exec db mysql -u change -p change` |
| Reconstruir tras cambiar el código | `docker compose up -d --build` |

## Variables de entorno principales

| Variable | Por defecto | Uso |
|----------|-------------|-----|
| `APP_PORT` | 8080 | Puerto de la aplicación en el host |
| `PMA_PORT` | 8081 | Puerto de phpMyAdmin |
| `MYSQL_DATABASE` | change | Nombre de la base de datos |
| `MYSQL_USER` / `MYSQL_PASSWORD` | change / *(cambiar)* | Usuario de la aplicación |
| `MYSQL_ROOT_PASSWORD` | *(cambiar)* | Contraseña de root de MySQL |
| `APP_KEY` | vacío | Si está vacío se genera automáticamente |
| `APP_ENV` / `APP_DEBUG` | production / false | Entorno de Laravel |
| `SEED_ON_START` | true | Sembrar datos si la BD está vacía |

Dentro del contenedor `DB_HOST` siempre vale `db` (nombre del servicio en la red de Compose).
