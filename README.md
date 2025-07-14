# Voyage Management System

Une application Laravel optimisée pour la gestion de voyages avec workflow complet, conçue pour les administrateurs et les chauffeurs.

## 🚀 Fonctionnalités

### Workflow de Voyage
1. **Réception d'un voyage** - Création par l'admin
2. **Attribution au sous-traitant** - Avec envoi de pièces jointes
3. **Validation par le sous-traitant** - Confirmation de réception
4. **Validation du décrochage** - Avec pièces jointes
5. **Validation CMR parallèle** - Deux validations simultanées requises
6. **Statut complet** - Voyage terminé

### Rôles Utilisateurs
- **Admin** : Gestion complète des voyages et utilisateurs
- **Chauffeur** : Validation des étapes assignées

### Optimisations
- ✅ Cache Redis pour les performances
- ✅ Indexation avancée de la base de données
- ✅ Stockage cloud pour les pièces jointes
- ✅ API RESTful avec authentification Sanctum
- ✅ Validation robuste des données
- ✅ Gestion des autorisations granulaires

## 📋 Prérequis

- PHP 8.1+
- Composer
- Node.js 18+
- MySQL 8.0+
- Redis 6.0+
- Extension PHP : `gd`, `fileinfo`, `redis`

## 🛠️ Installation

### 1. Cloner le projet
```bash
git clone <repository-url>
cd voyage-management
```

### 2. Installer les dépendances
```bash
# Dépendances PHP
composer install

# Dépendances Node.js
npm install
```

### 3. Configuration de l'environnement
```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 4. Configuration de la base de données
Modifier le fichier `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voyage_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Configuration Redis
```env
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 6. Configuration du stockage
Pour le développement local avec MinIO :
```env
FILESYSTEM_DISK=minio
MINIO_ACCESS_KEY=minioadmin
MINIO_SECRET_KEY=minioadmin
MINIO_BUCKET=voyage-attachments
MINIO_ENDPOINT=http://localhost:9000
```

### 7. Migrations et données initiales
```bash
# Exécuter les migrations
php artisan migrate

# Insérer les données initiales
php artisan db:seed
```

### 8. Créer le lien symbolique pour le stockage
```bash
php artisan storage:link
```

### 9. Compiler les assets
```bash
# Développement
npm run dev

# Production
npm run build
```

## 🚀 Démarrage

### Serveur de développement
```bash
# Démarrer le serveur Laravel
php artisan serve

# Démarrer Vite (dans un autre terminal)
npm run dev
```

### Services requis

#### Redis
```bash
# Ubuntu/Debian
sudo systemctl start redis-server

# macOS avec Homebrew
brew services start redis

# Docker
docker run -d -p 6379:6379 redis:alpine
```

#### MinIO (pour le développement)
```bash
# Docker
docker run -d \
  -p 9000:9000 \
  -p 9001:9001 \
  --name minio \
  -e "MINIO_ROOT_USER=minioadmin" \
  -e "MINIO_ROOT_PASSWORD=minioadmin" \
  minio/minio server /data --console-address ":9001"
```

## 📚 API Documentation

### Authentification
```bash
# Connexion
POST /api/auth/login
{
  "email": "admin@example.com",
  "password": "password"
}

# Déconnexion
POST /api/auth/logout
Authorization: Bearer {token}

# Informations utilisateur
GET /api/auth/user
Authorization: Bearer {token}
```

### Gestion des Voyages
```bash
# Liste des voyages
GET /api/voyages
Authorization: Bearer {token}

# Créer un voyage (Admin)
POST /api/voyages
Authorization: Bearer {token}

# Attribuer un voyage (Admin)
PUT /api/voyages/{id}/assign
Authorization: Bearer {token}

# Valider attribution (Chauffeur)
PATCH /api/voyages/{id}/validate-attribution
Authorization: Bearer {token}

# Valider décrochage (Chauffeur)
PATCH /api/voyages/{id}/validate-decrochage
Authorization: Bearer {token}

# Valider CMR (Admin/Chauffeur)
PATCH /api/voyages/{id}/validate-cmr
Authorization: Bearer {token}
```

### Gestion des Utilisateurs (Admin)
```bash
# Liste des utilisateurs
GET /api/users
Authorization: Bearer {token}

# Créer un utilisateur
POST /api/users
Authorization: Bearer {token}

# Chauffeurs disponibles
GET /api/users/drivers/available
Authorization: Bearer {token}
```

## 🗄️ Structure de la Base de Données

### Table `voyages`
- `id` (UUID) - Identifiant unique
- `id_facture` - Numéro de facture
- `date_recu` - Date de réception
- `tracteur_matricule` - Matricule du tracteur
- `sr_matricule` - Matricule S/R
- `fournisseur_id` - ID du fournisseur
- `sous_traitant_id` - ID du sous-traitant
- `type_voyage` - Type (aller/retour/aller-retour)
- `n_cmr` - Numéro CMR
- `montant_achat` / `montant_vente` - Montants
- `status` - Statut du voyage
- `reception_cmr1_valide` / `reception_cmr2_valide` - Validations CMR

### Statuts de Voyage
1. `initial` - Voyage créé
2. `attribue` - Attribué au chauffeur
3. `recu_attribution` - Attribution validée
4. `decrochage` - Décrochage validé
5. `reception_cmr` - En attente validation CMR
6. `complet` - Voyage terminé

## 🔧 Optimisations Implémentées

### Base de Données
- Index sur les colonnes fréquemment utilisées
- Index composites pour les requêtes complexes
- Contraintes de clés étrangères
- Types de données optimisés

### Cache
- Cache Redis pour les requêtes fréquentes
- Cache des relations Eloquent
- TTL configurables par type de données

### Sécurité
- Authentification Sanctum
- Validation des fichiers uploadés
- Autorisations granulaires avec Policies
- Protection CSRF

### Performance
- Eager loading des relations
- Pagination optimisée
- Compression des assets
- Gestion asynchrone des tâches

## 🧪 Tests

```bash
# Exécuter tous les tests
php artisan test

# Tests avec couverture
php artisan test --coverage

# Tests spécifiques
php artisan test --filter VoyageTest
```

## 📦 Déploiement

### Production avec Docker
```bash
# Construire l'image
docker build -t voyage-management .

# Démarrer avec docker-compose
docker-compose up -d
```

### Variables d'environnement de production
```env
APP_ENV=production
APP_DEBUG=false
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
FILESYSTEM_DISK=s3
```

## 🤝 Contribution

1. Fork le projet
2. Créer une branche feature (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 🆘 Support

Pour toute question ou problème :
- Créer une issue sur GitHub
- Consulter la documentation API
- Vérifier les logs dans `storage/logs/`

## 🔄 Changelog

### v1.0.0
- Workflow complet de gestion des voyages
- Authentification et autorisation
- Upload de pièces jointes
- Interface admin et chauffeur
- Optimisations de performance
