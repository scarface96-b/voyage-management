# 🪟 Windows Setup Guide - Voyage Management System

## Prerequisites

### 1. Install Docker Desktop
1. Download Docker Desktop from: https://www.docker.com/products/docker-desktop
2. Install and restart your computer
3. Start Docker Desktop and wait for it to be ready (green icon in system tray)

### 2. Install Git (if not already installed)
1. Download from: https://git-scm.com/download/win
2. Install with default settings

## Quick Setup (Recommended)

### Option 1: Automated Setup
1. **Download the project** (or clone with Git)
2. **Open Command Prompt as Administrator**
3. **Navigate to project folder:**
   ```cmd
   cd C:\path\to\voyage-management
   ```
4. **Run the setup script:**
   ```cmd
   setup-windows.bat
   ```
5. **Wait for setup to complete** (5-10 minutes)
6. **Open your browser:** http://localhost:8000

### Option 2: Manual Setup
If the automated script doesn't work, follow these steps:

1. **Open Command Prompt as Administrator**
2. **Navigate to project folder:**
   ```cmd
   cd C:\path\to\voyage-management
   ```

3. **Copy environment file:**
   ```cmd
   copy .env.example .env
   ```

4. **Start Docker containers:**
   ```cmd
   docker-compose up -d --build
   ```

5. **Install dependencies:**
   ```cmd
   docker-compose exec app composer install
   docker-compose exec app npm install
   ```

6. **Setup application:**
   ```cmd
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate:fresh --seed
   docker-compose exec app php artisan storage:link
   ```

## Access Your Application

### Main Application
- **URL:** http://localhost:8000
- **Admin Login:** admin@example.com / password
- **Driver Login:** driver@example.com / password

### Additional Services
- **MinIO Console:** http://localhost:9001 (minioadmin / minioadmin)
- **Database:** localhost:3306 (voyage_user / voyage_password)
- **Redis:** localhost:6379

## Common Windows Issues & Solutions

### Issue 1: "Docker is not running"
**Solution:**
1. Start Docker Desktop
2. Wait for the whale icon to be green in system tray
3. Run the setup script again

### Issue 2: "Port already in use"
**Solution:**
```cmd
# Stop any running containers
docker-compose down

# Check what's using the ports
netstat -ano | findstr :8000
netstat -ano | findstr :3306

# Kill the process if needed (replace PID with actual process ID)
taskkill /PID <PID> /F
```

### Issue 3: "Permission denied"
**Solution:**
1. Run Command Prompt as Administrator
2. Make sure Docker Desktop is running
3. Try the setup again

### Issue 4: "Containers won't start"
**Solution:**
```cmd
# Clean up Docker
docker-compose down -v
docker system prune -f

# Try setup again
setup-windows.bat
```

## Managing the Application

### Start the application:
```cmd
docker-compose up -d
```

### Stop the application:
```cmd
docker-compose down
```

### View logs:
```cmd
docker-compose logs -f
```

### Access container shell:
```cmd
docker-compose exec app sh
```

### Run Laravel commands:
```cmd
# Run migrations
docker-compose exec app php artisan migrate

# Clear cache
docker-compose exec app php artisan cache:clear

# Run tests
docker-compose exec app php artisan test
```

## Testing the API

### Using PowerShell (Windows 10/11):
```powershell
# Login to get token
$response = Invoke-RestMethod -Uri "http://localhost:8000/api/auth/login" -Method POST -Body @{
    email = "admin@example.com"
    password = "password"
} -ContentType "application/json"

$token = $response.token

# Get voyages list
$headers = @{ Authorization = "Bearer $token" }
Invoke-RestMethod -Uri "http://localhost:8000/api/voyages" -Headers $headers
```

### Using curl (if installed):
```cmd
# Login
curl -X POST http://localhost:8000/api/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@example.com\",\"password\":\"password\"}"

# Get voyages (replace TOKEN with actual token)
curl -X GET http://localhost:8000/api/voyages ^
  -H "Authorization: Bearer TOKEN"
```

## Development on Windows

### Using VS Code:
1. Install VS Code
2. Install Docker extension
3. Open project folder in VS Code
4. Use integrated terminal for commands

### File Permissions:
Windows handles Docker file permissions automatically, so you shouldn't encounter permission issues.

### Performance Tips:
1. **Enable WSL 2:** For better Docker performance
2. **Exclude from antivirus:** Add project folder to antivirus exclusions
3. **Close unnecessary apps:** Docker uses significant resources

## Troubleshooting

### Check Docker Status:
```cmd
docker --version
docker-compose --version
docker info
```

### Check Container Status:
```cmd
docker-compose ps
```

### View Container Logs:
```cmd
docker-compose logs app
docker-compose logs db
docker-compose logs redis
```

### Reset Everything:
```cmd
docker-compose down -v
docker system prune -a -f
setup-windows.bat
```

## Support

If you encounter issues:
1. Check the logs: `docker-compose logs`
2. Ensure Docker Desktop is running
3. Try running Command Prompt as Administrator
4. Check Windows Firewall settings
5. Restart Docker Desktop if needed

The application should be accessible at http://localhost:8000 once setup is complete!
