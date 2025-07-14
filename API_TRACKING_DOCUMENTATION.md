# API Documentation - Système de Tracking GPS

## Vue d'ensemble

Ce système de tracking GPS permet le suivi en temps réel des véhicules et chauffeurs pour les sous-traitants. Il inclut :

- Gestion des sous-traitants et leurs chauffeurs/véhicules
- Tracking GPS en temps réel
- Historique des positions
- Tableau de bord avec cartes
- API REST pour applications mobiles

## Authentification

Toutes les API nécessitent une authentification via Sanctum :

```bash
# Login
POST /api/auth/login
{
    "email": "user@example.com",
    "password": "password"
}

# Response
{
    "token": "1|abc123...",
    "user": {...}
}
```

Utilisez le token dans l'en-tête : `Authorization: Bearer {token}`

## API Endpoints

### 1. Gestion des Sous-traitants (Admin uniquement)

#### Lister les sous-traitants
```bash
GET /api/subcontractors
```

#### Créer un sous-traitant
```bash
POST /api/subcontractors
{
    "name": "Transport ABC",
    "email": "contact@transport-abc.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+33123456789",
    "address": "123 Rue de la Paix",
    "city": "Paris",
    "postal_code": "75001"
}
```

#### Assigner un chauffeur à un sous-traitant
```bash
POST /api/subcontractors/{id}/assign-driver
{
    "driver_id": 5,
    "notes": "Chauffeur expérimenté"
}
```

#### Assigner un véhicule à un sous-traitant
```bash
POST /api/subcontractors/{id}/assign-vehicle
{
    "vehicle_id": 3
}
```

### 2. Tracking des Véhicules

#### Mettre à jour la position d'un véhicule
```bash
POST /api/tracking/vehicles/{vehicle_id}/location
{
    "latitude": 48.8566,
    "longitude": 2.3522,
    "altitude": 35.0,
    "speed": 65.5,
    "heading": 180.0,
    "accuracy": 5.0,
    "engine_status": "on",
    "fuel_level": 75.5,
    "odometer": 125000.0,
    "driver_id": 5,
    "voyage_id": 10,
    "sensor_data": {
        "temperature": 22.5,
        "battery_voltage": 12.6
    }
}
```

#### Obtenir l'historique d'un véhicule
```bash
GET /api/tracking/vehicles/{vehicle_id}/history?start_date=2025-01-01&end_date=2025-01-31&limit=100
```

### 3. Tracking des Chauffeurs

#### Mettre à jour la position d'un chauffeur
```bash
POST /api/tracking/drivers/{driver_id}/location
{
    "latitude": 48.8566,
    "longitude": 2.3522,
    "accuracy": 5.0,
    "status": "driving",
    "duty_status": "on_duty",
    "vehicle_id": 3,
    "voyage_id": 10,
    "metadata": {
        "battery_level": 85,
        "signal_strength": -65
    }
}
```

#### Statuts disponibles pour les chauffeurs
- `available` : Disponible
- `driving` : En conduite
- `loading` : En chargement
- `unloading` : En déchargement
- `break` : En pause
- `offline` : Hors ligne

#### Statuts de service (conformité réglementaire)
- `on_duty` : En service
- `off_duty` : Hors service
- `driving` : En conduite
- `sleeper_berth` : En repos

### 4. Tracking des Voyages

#### Obtenir le tracking d'un voyage
```bash
GET /api/tracking/voyages/{voyage_id}
```

Response :
```json
{
    "voyage": {
        "id": 10,
        "id_facture": "FAC-2025-001",
        "status": "decrochage",
        "vehicle": {...},
        "driver": {...},
        "sous_traitant": {...}
    },
    "vehicle_tracking": [...],
    "driver_locations": [...],
    "current_location": {
        "latitude": 48.8566,
        "longitude": 2.3522,
        "tracked_at": "2025-01-15T10:30:00Z"
    },
    "has_active_tracking": true
}
```

### 5. Données en Temps Réel

#### Obtenir les données live pour le tableau de bord
```bash
GET /api/tracking/live-data
```

Response :
```json
{
    "timestamp": "2025-01-15T10:30:00Z",
    "vehicle_tracking": [...],
    "driver_locations": [...],
    "stats": {
        "active_vehicles": 5,
        "moving_vehicles": 3,
        "active_drivers": 8
    }
}
```

### 6. Rapports

#### Générer un rapport de tracking
```bash
POST /api/tracking/reports
{
    "start_date": "2025-01-01",
    "end_date": "2025-01-31",
    "vehicle_ids": [1, 2, 3],
    "driver_ids": [4, 5, 6],
    "format": "json"
}
```

## Interface Web

### Tableau de Bord Tracking
- URL : `/tracking`
- Carte en temps réel avec positions des véhicules/chauffeurs
- Statistiques live
- Mises à jour automatiques toutes les 30 secondes

### Gestion des Sous-traitants (Admin)
- URL : `/subcontractors`
- CRUD complet des sous-traitants
- Assignment des chauffeurs et véhicules
- Statistiques par sous-traitant

## Intégration Mobile

### Application Chauffeur
L'application mobile doit :

1. **S'authentifier** via l'API
2. **Envoyer la position** toutes les 30 secondes quand en service
3. **Mettre à jour le statut** selon l'activité
4. **Gérer les permissions** de géolocalisation

Exemple d'intégration JavaScript :
```javascript
// Envoyer la position
function sendLocation(position) {
    fetch('/api/tracking/drivers/5/location', {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            latitude: position.coords.latitude,
            longitude: position.coords.longitude,
            accuracy: position.coords.accuracy,
            status: 'driving',
            duty_status: 'on_duty'
        })
    });
}

// Obtenir la position GPS
navigator.geolocation.watchPosition(sendLocation, null, {
    enableHighAccuracy: true,
    timeout: 10000,
    maximumAge: 30000
});
```

### Dispositifs GPS

Pour les dispositifs GPS dédiés, utilisez l'endpoint véhicule :
```bash
POST /api/tracking/vehicles/{vehicle_id}/location
```

## Sécurité et Permissions

### Niveaux d'accès :
- **Admin** : Accès complet à tous les sous-traitants et données
- **Sous-traitant** : Accès uniquement à ses chauffeurs et véhicules
- **Chauffeur** : Peut uniquement mettre à jour sa propre position

### Validation des données :
- Coordonnées GPS validées (latitude: -90 à 90, longitude: -180 à 180)
- Vitesse et cap validés
- Authentification requise pour tous les endpoints

## Base de Données

### Tables principales :
- `subcontractor_drivers` : Relations sous-traitant ↔ chauffeur
- `vehicle_tracking` : Historique des positions véhicules
- `driver_locations` : Historique des positions chauffeurs
- `vehicles` : Véhicules avec `subcontractor_id` et `gps_enabled`

### Indexes pour performance :
- Index sur `tracked_at` et `located_at` pour les requêtes temporelles
- Index géospatial sur `latitude, longitude` pour les requêtes de proximité
- Index composites pour les filtres par utilisateur

## Déploiement

### Prérequis :
1. Base de données MySQL/PostgreSQL
2. Redis pour le cache (optionnel)
3. Queue worker pour les tâches asynchrones

### Commandes d'installation :
```bash
# Migrations
php artisan migrate

# Seeders
php artisan db:seed --class=RoleSeeder

# Cache des routes
php artisan route:cache

# Optimisation
php artisan config:cache
php artisan view:cache
```

### Configuration .env :
```env
# Base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voyage_management

# Queue (pour les notifications)
QUEUE_CONNECTION=redis

# Cache
CACHE_DRIVER=redis
SESSION_DRIVER=redis
```

## Monitoring et Maintenance

### Métriques importantes :
- Fréquence des mises à jour de position
- Précision GPS moyenne
- Temps de réponse API
- Nombre d'utilisateurs actifs

### Nettoyage des données :
```bash
# Supprimer les anciennes positions (> 6 mois)
php artisan tracking:cleanup --days=180
```

### Logs :
- Toutes les mises à jour de position sont loggées
- Erreurs GPS et problèmes de connectivité trackés
- Alertes automatiques pour les véhicules hors ligne > 2h

## Support et Dépannage

### Problèmes courants :

1. **Positions non mises à jour** :
   - Vérifier les permissions GPS
   - Contrôler la connectivité réseau
   - Valider le token d'authentification

2. **Précision GPS faible** :
   - Utiliser `enableHighAccuracy: true`
   - Augmenter la fréquence des mises à jour
   - Filtrer les positions avec faible précision

3. **Performance lente** :
   - Optimiser les requêtes avec indexes
   - Utiliser la pagination pour l'historique
   - Implémenter le cache Redis

### Contact Support :
- Email : support@voyage-management.com
- Documentation : `/docs/tracking`
- API Status : `/api/health`
