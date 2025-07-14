# 🚀 Quick Start Guide - Voyage Management System

## ✅ System is Running Successfully!

Your Voyage Management System is now operational at:
**http://localhost/voyage-management/public**

## 📊 Access the Dashboard

Visit the interactive dashboard to see system status and API documentation:
**http://localhost/voyage-management/public/dashboard**

The dashboard shows:
- ✅ System status (Database, API, Cache)
- 📈 Real-time statistics
- 📋 Complete API endpoint documentation
- 🔑 Default login credentials

## 🔐 Default Login Credentials

### Admin Account (Full Access)
- **Email:** admin@example.com
- **Password:** password

### Driver Account (Limited Access)
- **Email:** driver@example.com
- **Password:** password

## 🧪 Test the API

### 1. Quick API Test
Visit: **http://localhost/voyage-management/public/test**

This will show you:
```json
{
    "status": "success",
    "message": "Voyage Management API is working!",
    "data": {
        "roles": 2,
        "users": 2,
        "voyages": 0,
        "database_connected": true
    }
}
```

### 2. Login Test (PowerShell)
```powershell
# Login as Admin
$response = Invoke-RestMethod -Uri "http://localhost/voyage-management/public/api/auth/login" -Method POST -Body (@{
    email = "admin@example.com"
    password = "password"
} | ConvertTo-Json) -ContentType "application/json"

# Save the token
$token = $response.token
Write-Host "Login successful! Token: $token"

# Test API with token
$headers = @{ Authorization = "Bearer $token" }
$voyages = Invoke-RestMethod -Uri "http://localhost/voyage-management/public/api/voyages" -Headers $headers
Write-Host "Voyages retrieved: $($voyages.data.Count)"
```

### 3. Create a Test Voyage
```powershell
# Create a new voyage (using the token from above)
$voyageData = @{
    id_facture = "TEST-001"
    date_recu = (Get-Date).ToString("yyyy-MM-dd HH:mm:ss")
    tracteur_matricule = "TR-TEST-001"
    sr_matricule = "SR-TEST-001"
    fournisseur_id = 1
    type_voyage = "aller"
    depart_place_type = "Casablanca"
    arrive_place_type = "Rabat"
    n_cmr = "CMR-TEST-001"
    montant_achat = 1000.00
    montant_vente = 1200.00
    echeances = (Get-Date).AddDays(30).ToString("yyyy-MM-dd")
    modalites_paiement = "virement"
} | ConvertTo-Json

$newVoyage = Invoke-RestMethod -Uri "http://localhost/voyage-management/public/api/voyages" -Method POST -Body $voyageData -Headers $headers -ContentType "application/json"
Write-Host "Voyage created with ID: $($newVoyage.data.id)"
```

## 🔄 Complete Workflow Test

### Step 1: Create Voyage (Admin)
```bash
curl -X POST http://localhost/voyage-management/public/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

### Step 2: Assign to Driver (Admin)
```bash
curl -X PUT http://localhost/voyage-management/public/api/voyages/{voyage-id}/assign \
  -H "Authorization: Bearer {admin-token}" \
  -H "Content-Type: application/json" \
  -d '{"sous_traitant_id":2}'
```

### Step 3: Validate Attribution (Driver)
```bash
curl -X PATCH http://localhost/voyage-management/public/api/voyages/{voyage-id}/validate-attribution \
  -H "Authorization: Bearer {driver-token}"
```

## 📁 Key URLs

| Purpose | URL |
|---------|-----|
| **Main Application** | http://localhost/voyage-management/public |
| **Dashboard** | http://localhost/voyage-management/public/dashboard |
| **API Test** | http://localhost/voyage-management/public/test |
| **API Base** | http://localhost/voyage-management/public/api |
| **phpMyAdmin** | http://localhost/phpmyadmin |

## 🗄️ Database Access

- **Host:** localhost
- **Database:** voyage_management
- **Username:** root
- **Password:** (empty)
- **phpMyAdmin:** http://localhost/phpmyadmin

## 📋 Available API Endpoints

### Authentication
- `POST /api/auth/login` - User login
- `POST /api/auth/register` - User registration
- `POST /api/auth/logout` - User logout

### Voyages
- `GET /api/voyages` - List voyages (filtered by role)
- `POST /api/voyages` - Create new voyage (admin only)
- `GET /api/voyages/{id}` - Get voyage details
- `PUT /api/voyages/{id}/assign` - Assign voyage to driver (admin only)
- `PATCH /api/voyages/{id}/validate-attribution` - Validate attribution (driver)
- `PATCH /api/voyages/{id}/validate-decrochage` - Validate decrochage (driver)
- `PATCH /api/voyages/{id}/validate-cmr` - Validate CMR (admin)
- `GET /api/voyages/statistics` - Get statistics (admin only)

### Users
- `GET /api/users` - List users (admin only)
- `GET /api/user` - Get current user profile

## 🔧 Troubleshooting

### Issue: "Database connection failed"
1. Ensure MySQL is running in XAMPP
2. Check database exists: `voyage_management`
3. Run: `php artisan migrate:fresh --seed`

### Issue: "API returns 500 error"
1. Check Laravel logs: `storage/logs/laravel.log`
2. Ensure all dependencies installed: `composer install`
3. Clear cache: `php artisan cache:clear`

### Issue: "Routes not found"
1. Clear route cache: `php artisan route:clear`
2. Check .htaccess in public folder
3. Ensure mod_rewrite is enabled in Apache

## 🎯 Next Steps

1. **Explore the Dashboard** - Visit `/dashboard` to see system overview
2. **Test the API** - Use the provided PowerShell/curl examples
3. **Create Test Data** - Add voyages and test the workflow
4. **Review Documentation** - Check the API endpoints in the dashboard
5. **Customize** - Modify the system according to your needs

## 🆘 Need Help?

- Check `TROUBLESHOOTING.md` for common issues
- Review Laravel logs in `storage/logs/`
- Ensure all XAMPP services are running
- Verify database connection in phpMyAdmin

Your Voyage Management System is ready for use! 🎉
