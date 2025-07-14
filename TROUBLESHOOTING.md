# 🔧 Troubleshooting Guide - Voyage Management System

## Docker Desktop WSL Error (Common Windows Issue)

### The Error You're Seeing:
```
Docker Desktop - Unexpected WSL error
An unexpected error occurred while executing a WSL command.
```

### Quick Solutions:

#### Solution 1: Restart WSL and Docker
1. **Open PowerShell as Administrator**
2. **Restart WSL:**
   ```powershell
   wsl --shutdown
   wsl --unregister docker-desktop
   wsl --unregister docker-desktop-data
   ```
3. **Restart Docker Desktop**
4. **Wait for Docker to be ready** (green whale icon)
5. **Try setup again:**
   ```cmd
   setup-windows.bat
   ```

#### Solution 2: Use Hyper-V Instead of WSL2
1. **Open Docker Desktop Settings**
2. **Go to General tab**
3. **Uncheck "Use the WSL 2 based engine"**
4. **Apply & Restart**
5. **Try setup again**

#### Solution 3: Alternative Setup Without Docker

If Docker continues to cause issues, you can run the application using XAMPP (which you already have):

## 🚀 XAMPP Setup (No Docker Required)

### Prerequisites:
- XAMPP (already installed at `c:/xampp/`)
- Composer (download from https://getcomposer.org/)
- Node.js (download from https://nodejs.org/)

### Setup Steps:

1. **Start XAMPP Services:**
   - Open XAMPP Control Panel
   - Start Apache and MySQL

2. **Install Dependencies:**
   ```cmd
   cd c:\xampp\htdocs\voyage-management
   composer install
   npm install
   ```

3. **Setup Environment:**
   ```cmd
   copy .env.example .env
   ```

4. **Edit .env file** (use Notepad or VS Code):
   ```env
   APP_NAME="Voyage Management"
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://localhost/voyage-management/public

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=voyage_management
   DB_USERNAME=root
   DB_PASSWORD=

   CACHE_DRIVER=file
   FILESYSTEM_DISK=local
   QUEUE_CONNECTION=sync
   SESSION_DRIVER=file
   ```

5. **Create Database:**
   - Open http://localhost/phpmyadmin
   - Create new database: `voyage_management`

6. **Generate Key and Setup:**
   ```cmd
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

7. **Access Application:**
   - URL: http://localhost/voyage-management/public
   - Admin: admin@example.com / password
   - Driver: driver@example.com / password

## 🔄 Alternative: Portable XAMPP Setup

### Create a Batch File for Easy Start:
Create `start-xampp.bat`:

```batch
@echo off
echo Starting Voyage Management System...

:: Start XAMPP services
cd /d "C:\xampp"
start "" "xampp-control.exe"

:: Wait a moment for services to start
timeout /t 5 /nobreak >nul

:: Open application in browser
start "" "http://localhost/voyage-management/public"

echo.
echo Application started!
echo URL: http://localhost/voyage-management/public
echo.
echo Admin Login: admin@example.com / password
echo Driver Login: driver@example.com / password
echo.
pause
```

## 🐛 Common Issues & Solutions

### Issue 1: "Composer not found"
**Solution:**
1. Download Composer from https://getcomposer.org/
2. Install globally
3. Restart Command Prompt

### Issue 2: "Node.js not found"
**Solution:**
1. Download Node.js from https://nodejs.org/
2. Install with default settings
3. Restart Command Prompt

### Issue 3: "Database connection failed"
**Solution:**
1. Ensure MySQL is running in XAMPP
2. Check database name in .env file
3. Verify database exists in phpMyAdmin

### Issue 4: "Permission denied"
**Solution:**
1. Run Command Prompt as Administrator
2. Check folder permissions
3. Ensure XAMPP has write access

### Issue 5: "Port 80 already in use"
**Solution:**
1. Stop IIS if running:
   ```cmd
   net stop iisadmin
   net stop w3svc
   ```
2. Or change Apache port in XAMPP config

## 📱 Testing the API (XAMPP Setup)

### Using PowerShell:
```powershell
# Login
$response = Invoke-RestMethod -Uri "http://localhost/voyage-management/public/api/auth/login" -Method POST -Body (@{
    email = "admin@example.com"
    password = "password"
} | ConvertTo-Json) -ContentType "application/json"

$token = $response.token

# Get voyages
$headers = @{ Authorization = "Bearer $token" }
Invoke-RestMethod -Uri "http://localhost/voyage-management/public/api/voyages" -Headers $headers
```

### Using curl:
```cmd
curl -X POST http://localhost/voyage-management/public/api/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@example.com\",\"password\":\"password\"}"
```

## 🔧 Performance Optimization (XAMPP)

### 1. Enable OPcache:
Edit `c:\xampp\php\php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
```

### 2. Increase Memory Limits:
```ini
memory_limit = 512M
upload_max_filesize = 10M
post_max_size = 10M
```

### 3. MySQL Optimization:
Edit `c:\xampp\mysql\bin\my.ini`:
```ini
innodb_buffer_pool_size = 256M
query_cache_size = 32M
```

## 🆘 Still Having Issues?

### Option 1: Use Laravel Sail (Alternative Docker)
```cmd
composer require laravel/sail --dev
php artisan sail:install
./vendor/bin/sail up
```

### Option 2: Use Local Development Server
```cmd
php artisan serve --host=0.0.0.0 --port=8000
```

### Option 3: Contact Support
If none of these solutions work:
1. Check the Laravel logs: `storage/logs/laravel.log`
2. Check Apache error logs in XAMPP
3. Provide error details for further assistance

The XAMPP setup is often more reliable on Windows and doesn't require Docker!
