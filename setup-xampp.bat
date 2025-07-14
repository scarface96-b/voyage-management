@echo off
echo ========================================
echo   Voyage Management - XAMPP Setup
echo ========================================
echo.

:: Check if we're in the right directory
if not exist "artisan" (
    echo ERROR: Please run this script from the voyage-management directory
    echo Current directory: %CD%
    pause
    exit /b 1
)

:: Check if Composer is installed
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer is not installed!
    echo Please download and install Composer from: https://getcomposer.org/
    echo Then restart this script.
    pause
    exit /b 1
)

:: Check if Node.js is installed
node --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Node.js is not installed!
    echo Please download and install Node.js from: https://nodejs.org/
    echo Then restart this script.
    pause
    exit /b 1
)

echo Composer and Node.js are ready!
echo.

:: Copy environment file
if not exist .env (
    copy .env.example .env
    echo Created .env file
) else (
    echo .env file already exists
)

echo.
echo Installing PHP dependencies...
composer install --no-dev --optimize-autoloader

if %errorlevel% neq 0 (
    echo ERROR: Failed to install PHP dependencies!
    pause
    exit /b 1
)

echo.
echo Installing Node.js dependencies...
npm install --production

if %errorlevel% neq 0 (
    echo ERROR: Failed to install Node.js dependencies!
    pause
    exit /b 1
)

echo.
echo Generating application key...
php artisan key:generate --no-interaction

echo.
echo Setting up database...
echo Please ensure MySQL is running in XAMPP before continuing.
echo Press any key when MySQL is ready...
pause >nul

:: Create database if it doesn't exist
echo Creating database...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS voyage_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul

echo.
echo Running migrations and seeders...
php artisan migrate:fresh --seed --no-interaction

if %errorlevel% neq 0 (
    echo ERROR: Database migration failed!
    echo Please check:
    echo 1. MySQL is running in XAMPP
    echo 2. Database 'voyage_management' exists
    echo 3. .env file has correct database settings
    pause
    exit /b 1
)

echo.
echo Creating storage link...
php artisan storage:link --no-interaction

echo.
echo Building frontend assets...
npm run build

echo.
echo ========================================
echo           Setup Complete!
echo ========================================
echo.
echo Your application is now ready!
echo.
echo To access your application:
echo   1. Start Apache in XAMPP Control Panel
echo   2. Open: http://localhost/voyage-management/public
echo.
echo Default login credentials:
echo   Admin: admin@example.com / password
echo   Driver: driver@example.com / password
echo.
echo To start development server instead:
echo   php artisan serve
echo   Then open: http://localhost:8000
echo.
echo Database Management:
echo   phpMyAdmin: http://localhost/phpmyadmin
echo   Database: voyage_management
echo.
pause
