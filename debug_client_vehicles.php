<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Vehicle;
use App\Models\Client;

try {
    echo "=== Debug Client-Véhicules ===\n";
    
    // Afficher tous les clients
    echo "\n=== Tous les clients ===\n";
    $clients = Client::all();
    foreach ($clients as $client) {
        echo "ID: {$client->id} | Nom: {$client->name}\n";
    }
    
    // Afficher tous les véhicules avec leur propriétaire
    echo "\n=== Tous les véhicules ===\n";
    $vehicles = Vehicle::all();
    foreach ($vehicles as $vehicle) {
        echo "ID: {$vehicle->id} | {$vehicle->name} | Owner Type: {$vehicle->owner_type} | Owner ID: {$vehicle->owner_id}\n";
    }
    
    // Vérifier spécifiquement les véhicules de chaque client
    echo "\n=== Véhicules par client ===\n";
    foreach ($clients as $client) {
        $clientVehicles = Vehicle::where('owner_type', 'client')
                                ->where('owner_id', $client->id)
                                ->get();
        echo "Client '{$client->name}' (ID: {$client->id}) a {$clientVehicles->count()} véhicule(s)\n";
        foreach ($clientVehicles as $vehicle) {
            echo "  - {$vehicle->name} ({$vehicle->license_plate})\n";
        }
    }
    
    echo "\n=== Instructions ===\n";
    echo "Pour tester le filtrage :\n";
    echo "1. Sélectionnez 'Client A' dans le dropdown client\n";
    echo "2. Choisissez 'Véhicules du client'\n";
    echo "3. Vous devriez voir 2 véhicules s'afficher\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
