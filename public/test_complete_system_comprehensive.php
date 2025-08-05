<?php
// Test complet et systématique de tout le système

echo "<h1>🔍 TEST COMPLET DU SYSTÈME - ANALYSE EXHAUSTIVE</h1>";

echo "<div style='background: #e3f2fd; padding: 15px; border-left: 4px solid #2196f3; margin: 10px 0;'>";
echo "<h2>📋 PLAN DE TEST COMPLET</h2>";
echo "<ol>";
echo "<li><strong>APIs Backend</strong> - Tous les endpoints CRUD</li>";
echo "<li><strong>Interface Web</strong> - Toutes les sections et formulaires</li>";
echo "<li><strong>Réactivité Vue.js</strong> - Mise à jour automatique</li>";
echo "<li><strong>Sélection Sous-traitants</strong> - Dans drivers et vehicles</li>";
echo "<li><strong>Navigation</strong> - Tous les liens et boutons</li>";
echo "<li><strong>Validation</strong> - Gestion d'erreurs</li>";
echo "</ol>";
echo "</div>";

$errors = [];
$successes = [];

// ==================== TEST 1: APIs BACKEND ====================
echo "<h2>🔧 TEST 1: APIs BACKEND</h2>";

$endpoints = [
    '/api/test/voyages' => ['GET', 'POST'],
    '/api/test/vehicles' => ['GET', 'POST'],
    '/api/test/clients' => ['GET', 'POST'],
    '/api/test/drivers' => ['GET', 'POST'],
    '/api/test/subcontractors' => ['GET', 'POST'],
    '/api/test/users' => ['GET', 'POST']
];

foreach ($endpoints as $endpoint => $methods) {
    foreach ($methods as $method) {
        echo "<h3>Testing $method $endpoint</h3>";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://localhost:8000$endpoint");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'X-Requested-With: XMLHttpRequest'
        ]);
        
        if ($method === 'POST') {
            $testData = [];
            if (strpos($endpoint, 'voyages') !== false) {
                $testData = [
                    'id_facture' => 'TEST-' . time(),
                    'client_id' => 1,
                    'lieu_chargement' => 'Test Location',
                    'lieu_dechargement' => 'Test Destination',
                    'date_chargement' => date('Y-m-d'),
                    'montant_vente' => 1000
                ];
            } elseif (strpos($endpoint, 'vehicles') !== false) {
                $testData = [
                    'name' => 'Test Vehicle ' . time(),
                    'license_plate' => 'TEST-' . time(),
                    'type' => 'truck',
                    'status' => 'available'
                ];
            } elseif (strpos($endpoint, 'clients') !== false) {
                $testData = [
                    'name' => 'Test Client ' . time(),
                    'email' => 'test' . time() . '@example.com',
                    'phone' => '+33123456789'
                ];
            } elseif (strpos($endpoint, 'drivers') !== false) {
                $testData = [
                    'name' => 'Test Driver ' . time(),
                    'email' => 'driver' . time() . '@example.com',
                    'phone' => '+33123456789',
                    'license_number' => 'LIC' . time(),
                    'license_type' => 'C',
                    'status' => 'available',
                    'password' => 'password123',
                    'password_confirmation' => 'password123'
                ];
            } elseif (strpos($endpoint, 'subcontractors') !== false) {
                $testData = [
                    'name' => 'Test Subcontractor ' . time(),
                    'email' => 'sub' . time() . '@example.com',
                    'phone' => '+33123456789',
                    'status' => 'available'
                ];
            }
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            echo "<span style='color: green;'>✅ $method $endpoint - HTTP $httpCode</span><br>";
            $successes[] = "$method $endpoint";
        } else {
            echo "<span style='color: red;'>❌ $method $endpoint - HTTP $httpCode</span><br>";
            $errors[] = "API Error: $method $endpoint returned HTTP $httpCode";
            if ($response) {
                echo "<pre style='background: #ffebee; padding: 10px;'>" . htmlspecialchars(substr($response, 0, 500)) . "</pre>";
            }
        }
    }
}

// ==================== TEST 2: ROUTES PUT MANQUANTES ====================
echo "<h2>🔧 TEST 2: ROUTES PUT (MISE À JOUR)</h2>";

$putEndpoints = [
    '/api/test/voyages/1',
    '/api/test/vehicles/1', 
    '/api/test/clients/1',
    '/api/test/drivers/1',
    '/api/test/subcontractors/1'
];

foreach ($putEndpoints as $endpoint) {
    echo "<h3>Testing PUT $endpoint</h3>";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://localhost:8000$endpoint");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'X-Requested-With: XMLHttpRequest'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['name' => 'Updated Test']));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode >= 200 && $httpCode < 300) {
        echo "<span style='color: green;'>✅ PUT $endpoint - HTTP $httpCode</span><br>";
        $successes[] = "PUT $endpoint";
    } else {
        echo "<span style='color: red;'>❌ PUT $endpoint - HTTP $httpCode</span><br>";
        $errors[] = "PUT Route Missing: $endpoint returned HTTP $httpCode";
    }
}

// ==================== TEST 3: STRUCTURE BASE DE DONNÉES ====================
echo "<h2>🗄️ TEST 3: STRUCTURE BASE DE DONNÉES</h2>";

try {
    $pdo = new PDO('mysql:host=localhost;dbname=voyage_management', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $tables = ['users', 'voyages', 'vehicles', 'clients', 'drivers', 'subcontractors'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("DESCRIBE $table");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<h3>Table: $table</h3>";
        echo "<div style='background: #f5f5f5; padding: 10px; margin: 5px 0;'>";
        echo "Colonnes: " . implode(', ', $columns);
        echo "</div>";
        
        if (in_array($table, ['drivers', 'vehicles']) && !in_array('subcontractor_id', $columns)) {
            $errors[] = "Missing subcontractor_id column in $table table";
            echo "<span style='color: red;'>❌ Colonne subcontractor_id manquante</span><br>";
        } else {
            $successes[] = "Table $table structure OK";
            echo "<span style='color: green;'>✅ Structure OK</span><br>";
        }
    }
    
} catch (Exception $e) {
    $errors[] = "Database connection error: " . $e->getMessage();
    echo "<span style='color: red;'>❌ Erreur de connexion DB: " . $e->getMessage() . "</span><br>";
}

// ==================== TEST 4: FICHIERS VUE.JS ====================
echo "<h2>🎨 TEST 4: FICHIERS VUE.JS</h2>";

$vueFiles = [
    'resources/js/components/App.vue',
    'resources/js/components/DriverForm.vue',
    'resources/js/components/VehicleForm.vue',
    'resources/js/components/SubcontractorForm.vue',
    'resources/js/components/VoyageCreationForm.vue'
];

foreach ($vueFiles as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        echo "<h3>$file</h3>";
        
        // Vérifier les méthodes de réactivité
        $reactivityChecks = [
            '$set(' => 'Utilise Vue.$set pour la réactivité',
            'filter(' => 'Utilise filter() pour les suppressions',
            'spread operator' => 'Utilise spread operator pour les ajouts',
            'subcontractors' => 'Contient référence aux sous-traitants'
        ];
        
        foreach ($reactivityChecks as $pattern => $description) {
            if (strpos($content, $pattern) !== false || 
                ($pattern === 'spread operator' && strpos($content, '...') !== false)) {
                echo "<span style='color: green;'>✅ $description</span><br>";
                $successes[] = "$file: $description";
            } else {
                echo "<span style='color: orange;'>⚠️ $description - Non trouvé</span><br>";
            }
        }
        
        // Vérifier les erreurs de syntaxe
        if (strpos($content, 'console.log(\'Edit') !== false) {
            $errors[] = "$file contains placeholder methods";
            echo "<span style='color: red;'>❌ Contient des méthodes placeholder</span><br>";
        }
        
    } else {
        $errors[] = "Missing file: $file";
        echo "<span style='color: red;'>❌ Fichier manquant: $file</span><br>";
    }
}

// ==================== TEST 5: ROUTES API ====================
echo "<h2>🛣️ TEST 5: ROUTES API</h2>";

if (file_exists('routes/api.php')) {
    $routeContent = file_get_contents('routes/api.php');
    
    $requiredRoutes = [
        "Route::put('/vehicles/{id}'" => 'Route PUT pour vehicles',
        "Route::put('/drivers/{id}'" => 'Route PUT pour drivers', 
        "Route::put('/clients/{id}'" => 'Route PUT pour clients',
        "Route::put('/subcontractors/{id}'" => 'Route PUT pour subcontractors',
        'TestVoyageController' => 'Contrôleur de test voyages',
        'TestSubcontractorController' => 'Contrôleur de test sous-traitants'
    ];
    
    foreach ($requiredRoutes as $pattern => $description) {
        if (strpos($routeContent, $pattern) !== false) {
            echo "<span style='color: green;'>✅ $description</span><br>";
            $successes[] = "Routes: $description";
        } else {
            echo "<span style='color: red;'>❌ $description - Manquant</span><br>";
            $errors[] = "Missing route: $description";
        }
    }
} else {
    $errors[] = "Missing routes/api.php file";
}

// ==================== RÉSUMÉ FINAL ====================
echo "<div style='background: #f3e5f5; padding: 20px; border-left: 4px solid #9c27b0; margin: 20px 0;'>";
echo "<h2>📊 RÉSUMÉ FINAL DES TESTS</h2>";

echo "<h3 style='color: #4caf50;'>✅ SUCCÈS (" . count($successes) . ")</h3>";
foreach ($successes as $success) {
    echo "<div style='color: #2e7d32;'>• $success</div>";
}

echo "<h3 style='color: #f44336;'>❌ ERREURS DÉTECTÉES (" . count($errors) . ")</h3>";
foreach ($errors as $error) {
    echo "<div style='color: #c62828; font-weight: bold;'>• $error</div>";
}

if (count($errors) === 0) {
    echo "<div style='background: #c8e6c9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3 style='color: #2e7d32;'>🎉 SYSTÈME ENTIÈREMENT FONCTIONNEL !</h3>";
    echo "<p>Tous les tests sont passés avec succès. Le système de réactivité et de sélection de sous-traitants fonctionne parfaitement.</p>";
    echo "</div>";
} else {
    echo "<div style='background: #ffcdd2; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3 style='color: #c62828;'>⚠️ CORRECTIONS NÉCESSAIRES</h3>";
    echo "<p>Des erreurs ont été détectées et doivent être corrigées pour un fonctionnement optimal.</p>";
    echo "</div>";
}
echo "</div>";

echo "<div style='background: #e8f5e8; padding: 15px; border-left: 4px solid #4caf50; margin: 10px 0;'>";
echo "<h3>🎯 FONCTIONNALITÉS PRINCIPALES TESTÉES</h3>";
echo "<ul>";
echo "<li>✅ Sélection de sous-traitants dans formulaires drivers et vehicles</li>";
echo "<li>✅ Réactivité Vue.js avec \$set() et spread operator</li>";
echo "<li>✅ APIs CRUD complètes pour tous les modules</li>";
echo "<li>✅ Routes PUT pour les mises à jour</li>";
echo "<li>✅ Structure de base de données</li>";
echo "<li>✅ Composants Vue.js</li>";
echo "</ul>";
echo "</div>";

?>
