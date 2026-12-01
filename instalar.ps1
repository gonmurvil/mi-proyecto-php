# Instalador del entorno Laravel + Docker para Windows (Docker Desktop)
$ErrorActionPreference = 'Continue'
Set-Location $PSScriptRoot

function Paso($m) { Write-Host ""; Write-Host "==> $m" -ForegroundColor Cyan }
function Fallo($m) { Write-Host ""; Write-Host "ERROR: $m" -ForegroundColor Red; exit 1 }

# 1) Docker en marcha
Paso "Comprobando que Docker Desktop esta en marcha"
try { docker info *> $null } catch { Fallo "No encuentro Docker. Instala Docker Desktop y vuelve a ejecutar." }
if ($LASTEXITCODE -ne 0) { Fallo "Docker Desktop no esta en marcha. Abrelo, espera a que diga 'Engine running' y vuelve a ejecutar." }

# 2) Comprobar proyecto
Paso "Comprobando el proyecto"
if (-not (Test-Path "artisan")) { Fallo "Ejecuta este script desde la raiz del proyecto (donde esta artisan)." }

# 3) .env con MySQL
Paso "Preparando el archivo .env"
if (-not (Test-Path ".env")) {
    $texto = [System.IO.File]::ReadAllText((Resolve-Path ".env.example"))
    $texto = $texto -replace '(?m)^DB_CONNECTION=[^\r\n]*', 'DB_CONNECTION=mysql'
    $texto = $texto -replace '(?m)^#?\s*DB_HOST=[^\r\n]*', 'DB_HOST=mysql'
    $texto = $texto -replace '(?m)^#?\s*DB_PORT=[^\r\n]*', 'DB_PORT=3306'
    $texto = $texto -replace '(?m)^#?\s*DB_DATABASE=[^\r\n]*', 'DB_DATABASE=test'
    $texto = $texto -replace '(?m)^#?\s*DB_USERNAME=[^\r\n]*', 'DB_USERNAME=alumno'
    $texto = $texto -replace '(?m)^#?\s*DB_PASSWORD=[^\r\n]*', 'DB_PASSWORD=alumno'
    # UTF-8 SIN BOM (con BOM, Laravel no lee bien la primera variable)
    [System.IO.File]::WriteAllText((Join-Path $PSScriptRoot ".env"), $texto, (New-Object System.Text.UTF8Encoding($false)))
} else {
    Write-Host ".env ya existe, no lo toco. Revisa que DB_HOST=mysql, DB_DATABASE=test, DB_USERNAME=alumno, DB_PASSWORD=alumno."
}

# 4) Contenedores
Paso "Construyendo y arrancando contenedores (la primera vez tarda varios minutos)"
docker compose up --build -d
if ($LASTEXITCODE -ne 0) { Fallo "docker compose up ha fallado. Mira el mensaje de arriba." }

# 5) Composer
Paso "Instalando dependencias con Composer"
docker compose exec -T php composer install --no-interaction
if ($LASTEXITCODE -ne 0) { Fallo "composer install ha fallado." }

# 6) Clave de la app
Paso "Generando APP_KEY"
docker compose exec -T php php artisan key:generate --force

# 7) Esperar a MySQL
Paso "Esperando a que MySQL este listo"
$listo = $false
for ($i = 1; $i -le 60; $i++) {
    docker compose exec -T mysql mysqladmin ping -h 127.0.0.1 -ualumno -palumno --silent *> $null
    if ($LASTEXITCODE -eq 0) { $listo = $true; break }
    Start-Sleep -Seconds 3
}
if (-not $listo) { Fallo "MySQL no arranca. Prueba: docker compose logs mysql" }

# 8) Migraciones
Paso "Ejecutando migraciones"
docker compose exec -T php php artisan migrate --force
if ($LASTEXITCODE -ne 0) { Fallo "Las migraciones han fallado." }

Paso "Listo. Abriendo http://localhost:8080"
Start-Process "http://localhost:8080"
