# =====================================================================
# Pruebas de funcionamiento del despliegue CHANGE.ORG
# Ejecutar desde la raíz del proyecto:
#   powershell -ExecutionPolicy Bypass -File pruebas\pruebas.ps1
# =====================================================================
$ErrorActionPreference = "Continue"
$out = "pruebas\resultados_pruebas.txt"
"PRUEBAS DESPLIEGUE CHANGE.ORG - $(Get-Date)" | Out-File -Encoding utf8 $out
function T($titulo, [scriptblock]$cmd) {
    "`n==================== $titulo ====================" | Out-File -Append -Encoding utf8 $out
    & $cmd 2>&1 | ForEach-Object { "$_" } | Out-File -Append -Encoding utf8 $out
}
$DBU = "change"; $DBP = "change_secret"; $DB = "change"

T "1. Estado de los contenedores" { docker compose ps }
T "2. Imagenes y versiones" {
    docker compose exec -T app php -v
    docker compose exec -T app apache2 -v
    docker compose exec -T app composer --version
    docker compose exec -T app php artisan --version
    docker compose exec -T db mysql --version
}
T "3. Comunicacion app -> db (resolucion DNS de la red backend)" {
    docker compose exec -T app getent hosts db
    docker compose exec -T app php artisan migrate:status
}
T "4. Health check Laravel (GET /up)" { curl.exe -s -o NUL -w "HTTP %{http_code}`n" http://localhost:8080/up }
T "5. Paginas de la aplicacion monolitica" {
    foreach ($u in "/", "/peticiones/index", "/peticiones/1", "/login", "/register", "/build/manifest.json") {
        curl.exe -s -o NUL -w "GET $u -> HTTP %{http_code}`n" "http://localhost:8080$u"
    }
}
T "6. API (rutas /api) con Accept JSON" {
    curl.exe -s -i -H "Accept: application/json" http://localhost:8080/api/user
}
T "7. Datos en MySQL" {
    docker compose exec -T db mysql "-u$DBU" "-p$DBP" $DB -e "SHOW TABLES; SELECT id,titulo,estado FROM peticiones; SELECT id,nombre FROM categorias; SELECT COUNT(*) AS usuarios FROM users;"
}
T "8. Persistencia: se inserta un registro de prueba y un fichero subido" {
    docker compose exec -T db mysql "-u$DBU" "-p$DBP" $DB -e "INSERT INTO categorias (nombre,created_at,updated_at) VALUES ('Prueba persistencia',NOW(),NOW()); SELECT id,nombre FROM categorias;"
    docker compose exec -T app sh -c "echo persistente > public/peticiones/prueba_persistencia.txt && ls -l public/peticiones"
}
T "9. docker compose down (SIN -v, se conservan los volumenes)" {
    docker compose down
    docker volume ls --filter name=changeorg
}
T "10. docker compose up -d --build (contenedores nuevos)" {
    docker compose --progress quiet up -d --build
    Start-Sleep 35
    docker compose ps
}
T "11. Comprobacion de persistencia tras recrear los contenedores" {
    docker compose exec -T db mysql "-u$DBU" "-p$DBP" $DB -e "SELECT id,nombre FROM categorias; SELECT COUNT(*) AS usuarios FROM users;"
    docker compose exec -T app cat public/peticiones/prueba_persistencia.txt
    curl.exe -s -o NUL -w "GET / -> HTTP %{http_code}`n" http://localhost:8080/
}
T "12. Busqueda de errores en los logs" {
    docker compose logs app 2>&1 | Select-String -Pattern "error|exception|fatal|warn" -CaseSensitive:$false
    "--- fin busqueda app ---"
    docker compose logs db 2>&1 | Select-String -Pattern "\[ERROR\]"
    "--- fin busqueda db ---"
    docker compose logs --tail 25 app
}
"`nFIN DE LAS PRUEBAS" | Out-File -Append -Encoding utf8 $out
Write-Host "Pruebas terminadas. Resultado en $out"
