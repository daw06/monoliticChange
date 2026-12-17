@echo off
chcp 65001 >nul
cd /d "%~dp0"
set LOG=%~dp0instalar_breeze.log
echo ==== Instalacion de Laravel Breeze ==== > "%LOG%"

where php >nul 2>nul
if %errorlevel%==0 (set PHP=php) else (set PHP=C:\xampp\php\php.exe)
echo PHP usado: %PHP% >> "%LOG%"
"%PHP%" -v >> "%LOG%" 2>&1

echo. & echo [1/6] Copia de routes\web.php a routes\web_old.php
echo [1/6] copy web.php web_old.php >> "%LOG%"
copy /Y routes\web.php routes\web_old.php >> "%LOG%" 2>&1

echo [2/6] composer require laravel/breeze --dev
echo [2/6] composer require laravel/breeze --dev >> "%LOG%"
call composer require laravel/breeze --dev >> "%LOG%" 2>&1

echo [3/6] php artisan breeze:install blade
echo [3/6] php artisan breeze:install blade >> "%LOG%"
"%PHP%" artisan breeze:install blade --no-interaction >> "%LOG%" 2>&1

echo [4/6] npm install
echo [4/6] npm install >> "%LOG%"
call npm install >> "%LOG%" 2>&1

echo [5/6] npm run build
echo [5/6] npm run build >> "%LOG%"
call npm run build >> "%LOG%" 2>&1

echo [6/6] php artisan migrate
echo [6/6] php artisan migrate >> "%LOG%"
"%PHP%" artisan migrate --force >> "%LOG%" 2>&1

echo ==== FIN ==== >> "%LOG%"
echo.
echo Terminado. Puedes cerrar esta ventana.
pause
