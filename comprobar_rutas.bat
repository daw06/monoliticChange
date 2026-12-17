@echo off
cd /d "%~dp0"
php artisan optimize:clear > comprobar_rutas.log 2>&1
php artisan route:list --except-vendor >> comprobar_rutas.log 2>&1
php artisan view:cache >> comprobar_rutas.log 2>&1
php artisan view:clear >> comprobar_rutas.log 2>&1
