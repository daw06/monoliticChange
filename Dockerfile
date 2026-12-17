# syntax=docker/dockerfile:1
# =====================================================================
# CHANGE.ORG (monolítico Laravel 12) - imagen de despliegue
# Construcción multi-etapa:
#   1) vendor : instala dependencias PHP con Composer
#   2) assets : compila el frontend (Vite + Tailwind) con Node.js
#   3) final  : PHP 8.3 + Apache sirviendo /public
# Node y Composer solo se usan al construir: no quedan como servicios.
# =====================================================================

# ---------- Etapa 1: dependencias PHP (Composer) ----------
FROM composer:2.11 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
# Se instalan también las dependencias de desarrollo porque el seeder
# usa factories (fakerphp/faker) para crear los datos iniciales.
RUN composer install --no-interaction --prefer-dist --no-scripts \
        --no-autoloader --no-progress --ignore-platform-reqs

# ---------- Etapa 2: assets del frontend (Node.js + Vite) ----------
FROM node:26-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
# Tailwind escanea las vistas de paginación de Laravel
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views \
     ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

# ---------- Etapa 3: imagen final (PHP 8.3 + Apache) ----------
FROM php:8.3-apache

# Extensiones PHP necesarias para Laravel + MySQL
RUN docker-php-ext-install pdo_mysql opcache \
 && a2enmod rewrite headers \
 && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
 && a2enconf servername

# Configuración de PHP y Apache (DocumentRoot -> /var/www/html/public)
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-laravel.ini
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Composer (solo el binario) para generar el autoloader
COPY --from=vendor /usr/bin/composer /usr/bin/composer
COPY --from=vendor /app/vendor ./vendor
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-interaction \
 && mkdir -p storage/framework/cache/data storage/framework/sessions \
             storage/framework/views storage/logs storage/app/public \
             bootstrap/cache public/peticiones \
 && chown -R www-data:www-data storage bootstrap/cache public/peticiones

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
