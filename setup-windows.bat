@echo off
echo ========================================
echo    Voyage Management - Windows Setup
echo ========================================
echo.

:: Check if Docker Desktop is installed
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker Desktop is not installed or not running!
    echo Please install Docker Desktop from: https://www.docker.com/products/docker-desktop
    echo Then restart this script.
    pause
    exit /b 1
)

:: Check if Docker is running
docker info >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker Desktop is not running!
    echo Please start Docker Desktop and wait for it to be ready.
    echo Then restart this script.
    pause
    exit /b 1
)

echo Docker is ready!
echo.

:: Copy environment file
if not exist .env (
    copy .env.example .env
    echo Created .env file
) else (
    echo .env file already exists
)

echo.
echo Building and starting containers...
echo This may take several minutes on first run...
echo.

:: Build and start containers
docker-compose up -d --build

if %errorlevel% neq 0 (
    echo ERROR: Failed to start containers!
    pause
    exit /b 1
)

echo.
echo Waiting for containers to be ready...
timeout /t 10 /nobreak >nul

:: Install PHP dependencies
echo Installing PHP dependencies...
docker-compose exec -T app composer install --no-interaction

:: Install Node.js dependencies
echo Installing Node.js dependencies...
docker-compose exec -T app npm install

:: Generate application key
echo Generating application key...
docker-compose exec -T app php artisan key:generate --no-interaction

:: Run migrations and seeders
echo Setting up database...
docker-compose exec -T app php artisan migrate:fresh --seed --no-interaction

:: Create storage link
echo Creating storage link...
docker-compose exec -T app php artisan storage:link --no-interaction

echo.
echo ========================================
echo           Setup Complete!
echo ========================================
echo.
echo Your application is now running at:
echo   http://localhost:8000
echo.
echo Default login credentials:
echo   Admin: admin@example.com / password
echo   Driver: driver@example.com / password
echo.
echo Additional services:
echo   MinIO Console: http://localhost:9001
echo   MinIO Credentials: minioadmin / minioadmin
echo.
echo To stop the application: docker-compose down
echo To view logs: docker-compose logs -f
echo.
pause
