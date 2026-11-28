# Entorno Docker (Windows / Docker Desktop)

Servicios: **Nginx** (http://localhost:8080) · **PHP 8.3-FPM** (+ Composer, Xdebug) · **MySQL 8** (usuario `alumno` / `alumno`, base de datos `test`).

## Requisitos
- Docker Desktop abierto (*Engine running*). Recomendado: *Settings → General → Use the WSL 2 based engine*.

## Primera vez
Doble clic en **`instalar.bat`**. Crea el `.env` (con MySQL), levanta los contenedores, instala Composer, genera la `APP_KEY`, migra la base de datos y abre el navegador.

## Día a día
- `iniciar.bat` → arranca el entorno y abre http://localhost:8080
- `parar.bat` → lo detiene

## Comandos útiles (PowerShell, en la raíz del proyecto)
```
docker compose exec php php artisan migrate
docker compose exec php composer require paquete/nombre
docker compose logs -f
docker compose down -v      # borra también la base de datos
```

## Problemas habituales
- `port is already allocated`: cambia `8080:80` o `3306:3306` en `docker-compose.yml` (p. ej. `8081:80`, `3307:3306`).
- Muy lento: clona el proyecto dentro de WSL (`\\wsl$\Ubuntu\home\TU_USUARIO\`) en lugar de `C:\`.
- Para depurar con Xdebug: `xdebug.mode=debug` en `docker/php/xdebug.ini` y `docker compose up --build -d`.
