<?php

require_once 'vendor/autoload.php';

// Test the client vehicle filtering feature
echo "=== Test de la fonctionnalité Véhicules du Client ===\n\n";

// Test 1: Get all vehicles with owners
echo "1. Test de l'endpoint des véhicules avec propriétaires:\n";
$response = file_get_contents('http://localhost:8000/api/test/vehicles/all-with-owners');
$vehicles = json_decode($response, true);

if ($vehicles && isset($vehicles['data'])) {
    echo "✅ Endpoint fonctionne - " . count($vehicles['data']) . " véhicules trouvés\n";
    
    // Show vehicles by owner type
    $byOwnerType = [];
    foreach ($vehicles['data'] as $vehicle) {
        $ownerType = $vehicle['owner_type'] ?? 'company';
        if (!isset($byOwnerType[$ownerType])) {
            $byOwnerType[$ownerType] = 0;
        }
        $byOwnerType[$ownerType]++;
    }
    
    echo "Répartition par type de propriétaire:\n";
    foreach ($byOwnerType as $type => $count) {
        echo "  - $type: $count véhicules\n";
    }
} else {
    echo "❌ Erreur lors de la récupération des véhicules\n";
}

echo "\n";

// Test 2: Get clients
echo "2. Test de l'endpoint des clients:\n";
$response = file_get_contents('http://localhost:8000/api/test/clients');
$clients = json_decode($response, true);

if ($clients && isset($clients['data'])) {
    echo "✅ Endpoint fonctionne - " . count($clients['data']) . " clients trouvés\n";
    
    // Test filtering vehicles by client
    if (count($clients['data']) > 0) {
        $firstClient = $clients['data'][0];
        echo "\n3. Test du filtrage des véhicules pour le client: " . $firstClient['name'] . "\n";
        
        $response = file_get_contents('http://localhost:8000/api/test/vehicles/client/' . $firstClient['id']);
        $clientVehicles = json_decode($response, true);
        
        if ($clientVehicles && isset($clientVehicles['data'])) {
            echo "✅ Filtrage fonctionne - " . count($clientVehicles['data']) . " véhicules pour ce client\n";
            
            foreach ($clientVehicles['data'] as $vehicle) {
                echo "  - " . $vehicle['name'] . " (" . $vehicle['registration_number'] . ")\n";
            }
        } else {
            echo "❌ Erreur lors du filtrage des véhicules par client\n";
        }
    }
} else {
    echo "❌ Erreur lors de la récupération des clients\n";
}

echo "\n=== Test terminé ===\n";
