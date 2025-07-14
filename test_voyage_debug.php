<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Testing Voyage Creation Debug ===\n";

// Test data similar to what Vue.js is sending
$testData = [
    'id_facture' => 'FAC-TEST-' . time(),
    'date_recu' => date('Y-m-d'),
    'tracteur_matricule' => 'TR-' . time(),
    'sr_matricule' => 'SR-' . time(),
    'fournisseur_id' => 1, // Admin User
    'driver_id' => 2, // Test Driver
    'sous_traitant_id' => 2, // Test Driver
    'vehicle_id' => 1, // Test Vehicle
    'type_voyage' => 'aller',
    'depart_place_type' => 'Paris',
    'arrive_place_type' => 'Lyon',
    'n_cmr' => 'CMR-' . time(),
    'montant_achat' => 1000.00,
    'montant_vente' => 1200.00,
    'echeances' => date('Y-m-d', strtotime('+30 days')),
    'modalites_paiement' => 'virement',
    'date_depart' => '2025-07-17',
    'heure_depart' => '19:20',
];

echo "Test data:\n";
print_r($testData);

// Check if users exist
echo "\n=== Checking Users ===\n";
$user1 = App\Models\User::find(1);
$user2 = App\Models\User::find(2);
$vehicle1 = App\Models\Vehicle::find(1);

echo "User ID 1: " . ($user1 ? "EXISTS - {$user1->name}" : "NOT FOUND") . "\n";
echo "User ID 2: " . ($user2 ? "EXISTS - {$user2->name}" : "NOT FOUND") . "\n";
echo "Vehicle ID 1: " . ($vehicle1 ? "EXISTS - {$vehicle1->name}" : "NOT FOUND") . "\n";

// Test validation manually
echo "\n=== Testing Validation ===\n";
$request = new Illuminate\Http\Request();
$request->merge($testData);

$validator = Illuminate\Support\Facades\Validator::make($testData, [
    'id_facture' => 'required|string|max:255',
    'date_recu' => 'required|date',
    'tracteur_matricule' => 'nullable|string|max:255',
    'sr_matricule' => 'nullable|string|max:255',
    'fournisseur_id' => 'required|exists:users,id',
    'sous_traitant_id' => 'nullable|exists:users,id',
    'vehicle_id' => 'nullable|exists:vehicles,id',
    'driver_id' => 'nullable|exists:users,id',
    'type_voyage' => 'nullable|string|max:255',
    'depart_place_type' => 'required|string|max:255',
    'arrive_place_type' => 'required|string|max:255',
    'n_cmr' => 'nullable|string|max:255',
    'montant_achat' => 'nullable|numeric|min:0',
    'montant_vente' => 'nullable|numeric|min:0',
    'echeances' => 'nullable|date',
    'modalites_paiement' => 'nullable|string|max:255',
]);

if ($validator->fails()) {
    echo "Validation FAILED:\n";
    foreach ($validator->errors()->all() as $error) {
        echo "- $error\n";
    }
} else {
    echo "Validation PASSED\n";
    
    // Try to create voyage
    try {
        $voyage = App\Models\Voyage::create($testData);
        echo "Voyage created successfully with ID: {$voyage->id}\n";
    } catch (Exception $e) {
        echo "Database error: " . $e->getMessage() . "\n";
    }
}
