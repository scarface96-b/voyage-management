<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Vehicle;
use App\Models\Client;

try {
    echo "=== Création de véhicules de test ===\n";
    
    // Récupérer les clients existants
    $clients = Client::all();
    echo "Clients trouvés: " . $clients->count() . "\n";
    
    foreach ($clients as $client) {
        echo "Client: {$client->name} (ID: {$client->id})\n";
    }
    
    if ($clients->count() > 0) {
        $firstClient = $clients->first();
        
        // Créer des véhicules pour le premier client
        $vehicles = [
            [
                'name' => 'Tracteur Client ' . $firstClient->name,
                'registration_number' => 'REG-' . $firstClient->id . '-001',
                'license_plate' => 'TC-' . str_pad($firstClient->id, 3, '0', STR_PAD_LEFT) . '-01',
                'type' => 'truck',
                'brand' => 'Volvo',
                'model' => 'FH16',
                'year' => 2020,
                'capacity' => 40.00,
                'status' => 'available',
                'fuel_type' => 'diesel',
                'owner_type' => 'client',
                'owner_id' => $firstClient->id,
            ],
            [
                'name' => 'Van Client ' . $firstClient->name,
                'registration_number' => 'REG-' . $firstClient->id . '-002',
                'license_plate' => 'VC-' . str_pad($firstClient->id, 3, '0', STR_PAD_LEFT) . '-01',
                'type' => 'van',
                'brand' => 'Mercedes',
                'model' => 'Sprinter',
                'year' => 2021,
                'capacity' => 3.50,
                'status' => 'available',
                'fuel_type' => 'diesel',
                'owner_type' => 'client',
                'owner_id' => $firstClient->id,
            ]
        ];
        
        foreach ($vehicles as $vehicleData) {
            $vehicle = Vehicle::create($vehicleData);
            echo "✅ Véhicule créé: {$vehicle->name} (ID: {$vehicle->id}) pour client {$firstClient->name}\n";
        }
        
        // Créer aussi quelques véhicules d'entreprise
        $companyVehicles = [
            [
                'name' => 'Camion Entreprise 1',
                'registration_number' => 'COMP-001',
                'license_plate' => 'CE-001',
                'type' => 'truck',
                'brand' => 'Scania',
                'model' => 'R450',
                'year' => 2019,
                'capacity' => 25.00,
                'status' => 'available',
                'fuel_type' => 'diesel',
                'owner_type' => 'company',
                'owner_id' => null,
            ],
            [
                'name' => 'Fourgon Entreprise 1',
                'registration_number' => 'COMP-002',
                'license_plate' => 'CE-002',
                'type' => 'van',
                'brand' => 'Iveco',
                'model' => 'Daily',
                'year' => 2020,
                'capacity' => 2.30,
                'status' => 'available',
                'fuel_type' => 'diesel',
                'owner_type' => 'company',
                'owner_id' => null,
            ]
        ];
        
        foreach ($companyVehicles as $vehicleData) {
            $vehicle = Vehicle::create($vehicleData);
            echo "✅ Véhicule entreprise créé: {$vehicle->name} (ID: {$vehicle->id})\n";
        }
    }
    
    // Afficher tous les véhicules
    echo "\n=== Tous les véhicules ===\n";
    $allVehicles = Vehicle::all();
    foreach ($allVehicles as $vehicle) {
        echo "ID: {$vehicle->id} | {$vehicle->name} | Type: {$vehicle->owner_type} | Owner ID: {$vehicle->owner_id} | Plaque: {$vehicle->license_plate}\n";
    }
    
    echo "\n🎉 Véhicules de test créés avec succès!\n";
    echo "\nMaintenant vous pouvez tester:\n";
    echo "1. Aller sur la page de création de voyage\n";
    echo "2. Sélectionner le client '{$firstClient->name}'\n";
    echo "3. Choisir 'Véhicules du client'\n";
    echo "4. Vérifier que les véhicules du client s'affichent\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
