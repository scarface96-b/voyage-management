<?php
/**
 * Test pour démontrer comment l'admin peut connaître l'emplacement des chauffeurs
 * 
 * Ce fichier montre les différentes méthodes disponibles pour l'admin
 * pour suivre et localiser les chauffeurs dans le système.
 */

require_once 'vendor/autoload.php';

// Configuration de base
$host = 'localhost';
$dbname = 'voyage_management';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== SYSTÈME DE TRACKING DES CHAUFFEURS POUR L'ADMIN ===\n\n";
    
    // 1. Méthode 1: Dashboard Web de Tracking
    echo "1. 📊 DASHBOARD WEB DE TRACKING\n";
    echo "   URL: http://localhost/voyage-management/tracking\n";
    echo "   - L'admin accède au dashboard de tracking\n";
    echo "   - Voit tous les chauffeurs en temps réel\n";
    echo "   - Carte interactive avec positions\n";
    echo "   - Statistiques live\n\n";
    
    // 2. Méthode 2: API de données live
    echo "2. 🔄 API DE DONNÉES EN TEMPS RÉEL\n";
    echo "   Endpoint: GET /tracking/live-data\n";
    echo "   - Mise à jour automatique toutes les 30 secondes\n";
    echo "   - Positions de tous les chauffeurs\n";
    echo "   - Statuts actuels (driving, available, break, etc.)\n\n";
    
    // 3. Vérifier les chauffeurs dans la base de données
    echo "3. 👥 CHAUFFEURS ACTUELS DANS LE SYSTÈME:\n";
    $stmt = $pdo->query("
        SELECT u.id, u.name, u.email, r.name as role_name
        FROM users u 
        JOIN roles r ON u.role_id = r.id 
        WHERE r.name IN ('driver', 'sous_traitant')
        ORDER BY u.name
    ");
    
    $drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($drivers)) {
        echo "   ❌ Aucun chauffeur trouvé dans le système\n";
        echo "   💡 Créons des chauffeurs de test...\n\n";
        
        // Créer des chauffeurs de test
        createTestDrivers($pdo);
        
        // Récupérer à nouveau
        $stmt = $pdo->query("
            SELECT u.id, u.name, u.email, r.name as role_name
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE r.name IN ('driver', 'sous_traitant')
            ORDER BY u.name
        ");
        $drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    foreach ($drivers as $driver) {
        echo "   - {$driver['name']} ({$driver['email']}) - Rôle: {$driver['role_name']}\n";
    }
    echo "\n";
    
    // 4. Vérifier les positions des chauffeurs
    echo "4. 📍 POSITIONS ACTUELLES DES CHAUFFEURS:\n";
    $stmt = $pdo->query("
        SELECT 
            dl.id,
            u.name as driver_name,
            dl.latitude,
            dl.longitude,
            dl.status,
            dl.duty_status,
            dl.located_at,
            dl.location_source
        FROM driver_locations dl
        JOIN users u ON dl.driver_id = u.id
        WHERE dl.located_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
        ORDER BY dl.located_at DESC
    ");
    
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($locations)) {
        echo "   ❌ Aucune position récente trouvée\n";
        echo "   💡 Créons des positions de test...\n\n";
        
        // Créer des positions de test
        createTestLocations($pdo, $drivers);
        
        // Récupérer à nouveau
        $stmt = $pdo->query("
            SELECT 
                dl.id,
                u.name as driver_name,
                dl.latitude,
                dl.longitude,
                dl.status,
                dl.duty_status,
                dl.located_at,
                dl.location_source
            FROM driver_locations dl
            JOIN users u ON dl.driver_id = u.id
            WHERE dl.located_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
            ORDER BY dl.located_at DESC
        ");
        $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    foreach ($locations as $location) {
        echo "   🚛 {$location['driver_name']}\n";
        echo "      📍 Position: {$location['latitude']}, {$location['longitude']}\n";
        echo "      🔄 Statut: {$location['status']} | Service: {$location['duty_status']}\n";
        echo "      ⏰ Dernière mise à jour: {$location['located_at']}\n";
        echo "      📱 Source: {$location['location_source']}\n\n";
    }
    
    // 5. Méthodes d'accès pour l'admin
    echo "5. 🔑 MÉTHODES D'ACCÈS POUR L'ADMIN:\n\n";
    
    echo "   A) 🌐 INTERFACE WEB:\n";
    echo "      - Dashboard: http://localhost/voyage-management/tracking\n";
    echo "      - Carte en temps réel avec tous les chauffeurs\n";
    echo "      - Tableaux avec statuts et dernières positions\n";
    echo "      - Mise à jour automatique toutes les 30 secondes\n\n";
    
    echo "   B) 📊 API ENDPOINTS:\n";
    echo "      - GET /tracking/live-data (données temps réel)\n";
    echo "      - GET /tracking/driver/{id}/history (historique chauffeur)\n";
    echo "      - POST /tracking/report (génération rapports)\n\n";
    
    echo "   C) 📱 MISE À JOUR DES POSITIONS:\n";
    echo "      - Les chauffeurs mettent à jour via interface web\n";
    echo "      - Dispositifs GPS automatiques (si installés)\n";
    echo "      - Mise à jour manuelle par l'admin si nécessaire\n\n";
    
    // 6. Exemple de requête pour l'admin
    echo "6. 🔍 EXEMPLE DE REQUÊTE ADMIN:\n";
    echo "   Pour voir tous les chauffeurs actifs:\n\n";
    
    $stmt = $pdo->query("
        SELECT 
            u.name as chauffeur,
            dl.status as statut_actuel,
            dl.duty_status as statut_service,
            CONCAT(dl.latitude, ', ', dl.longitude) as position,
            dl.located_at as derniere_position,
            CASE 
                WHEN dl.located_at >= DATE_SUB(NOW(), INTERVAL 30 MINUTE) THEN '🟢 En ligne'
                WHEN dl.located_at >= DATE_SUB(NOW(), INTERVAL 2 HOUR) THEN '🟡 Récent'
                ELSE '🔴 Hors ligne'
            END as statut_connexion
        FROM users u
        LEFT JOIN (
            SELECT driver_id, status, duty_status, latitude, longitude, located_at,
                   ROW_NUMBER() OVER (PARTITION BY driver_id ORDER BY located_at DESC) as rn
            FROM driver_locations
        ) dl ON u.id = dl.driver_id AND dl.rn = 1
        JOIN roles r ON u.role_id = r.id
        WHERE r.name IN ('driver', 'sous_traitant')
        ORDER BY dl.located_at DESC
    ");
    
    $adminView = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "   RÉSULTAT:\n";
    foreach ($adminView as $row) {
        echo "   {$row['statut_connexion']} {$row['chauffeur']}\n";
        echo "      Statut: {$row['statut_actuel']} | Service: {$row['statut_service']}\n";
        if ($row['position']) {
            echo "      Position: {$row['position']}\n";
            echo "      Dernière mise à jour: {$row['derniere_position']}\n";
        } else {
            echo "      ❌ Aucune position enregistrée\n";
        }
        echo "\n";
    }
    
    // 7. Instructions pour l'admin
    echo "7. 📋 INSTRUCTIONS POUR L'ADMIN:\n\n";
    echo "   ÉTAPE 1: Accéder au dashboard\n";
    echo "   → Aller sur: http://localhost/voyage-management/tracking\n";
    echo "   → Se connecter avec un compte admin\n\n";
    
    echo "   ÉTAPE 2: Voir les positions en temps réel\n";
    echo "   → La carte affiche tous les chauffeurs\n";
    echo "   → Les tableaux montrent les statuts actuels\n";
    echo "   → Mise à jour automatique toutes les 30 secondes\n\n";
    
    echo "   ÉTAPE 3: Consulter l'historique\n";
    echo "   → Cliquer sur un chauffeur pour voir son historique\n";
    echo "   → Générer des rapports de tracking\n";
    echo "   → Filtrer par dates et chauffeurs\n\n";
    
    echo "   ÉTAPE 4: Gérer les alertes\n";
    echo "   → Chauffeurs hors ligne > 2h = alerte rouge\n";
    echo "   → Positions non mises à jour = notification\n";
    echo "   → Statuts anormaux = investigation\n\n";
    
    echo "✅ RÉSUMÉ: L'admin peut connaître l'emplacement des chauffeurs via:\n";
    echo "   - Dashboard web avec carte temps réel\n";
    echo "   - API pour intégrations personnalisées\n";
    echo "   - Rapports et historiques détaillés\n";
    echo "   - Alertes automatiques pour problèmes\n\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "\n";
}

function createTestDrivers($pdo) {
    // Vérifier si le rôle driver existe
    $stmt = $pdo->query("SELECT id FROM roles WHERE name = 'driver'");
    $driverRole = $stmt->fetch();
    
    if (!$driverRole) {
        echo "   ⚠️  Rôle 'driver' non trouvé, création...\n";
        $pdo->exec("INSERT INTO roles (name) VALUES ('driver')");
        $stmt = $pdo->query("SELECT id FROM roles WHERE name = 'driver'");
        $driverRole = $stmt->fetch();
    }
    
    $drivers = [
        ['name' => 'Jean Dupont', 'email' => 'jean.dupont@transport.com'],
        ['name' => 'Marie Martin', 'email' => 'marie.martin@transport.com'],
        ['name' => 'Pierre Durand', 'email' => 'pierre.durand@transport.com'],
    ];
    
    foreach ($drivers as $driver) {
        $stmt = $pdo->prepare("
            INSERT IGNORE INTO users (name, email, password, role_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?, NOW(), NOW())
        ");
        $stmt->execute([
            $driver['name'],
            $driver['email'],
            password_hash('password123', PASSWORD_DEFAULT),
            $driverRole['id']
        ]);
    }
    
    echo "   ✅ Chauffeurs de test créés\n\n";
}

function createTestLocations($pdo, $drivers) {
    $locations = [
        ['lat' => 48.8566, 'lng' => 2.3522, 'status' => 'driving', 'duty' => 'on_duty'],     // Paris
        ['lat' => 45.7640, 'lng' => 4.8357, 'status' => 'loading', 'duty' => 'on_duty'],    // Lyon
        ['lat' => 43.2965, 'lng' => 5.3698, 'status' => 'available', 'duty' => 'off_duty'], // Marseille
    ];
    
    foreach ($drivers as $index => $driver) {
        if (isset($locations[$index])) {
            $loc = $locations[$index];
            $stmt = $pdo->prepare("
                INSERT INTO driver_locations 
                (driver_id, latitude, longitude, accuracy, status, duty_status, located_at, location_source, created_at, updated_at) 
                VALUES (?, ?, ?, 5.0, ?, ?, NOW(), 'manual', NOW(), NOW())
            ");
            $stmt->execute([
                $driver['id'],
                $loc['lat'],
                $loc['lng'],
                $loc['status'],
                $loc['duty']
            ]);
        }
    }
    
    echo "   ✅ Positions de test créées\n\n";
}
?>
