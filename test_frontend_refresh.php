<?php
// Test to verify frontend refresh issue

echo "=== Testing Frontend Refresh Issue ===\n\n";

// Check current voyage count
$response = file_get_contents('http://localhost:8000/api/test/voyages');
$data = json_decode($response, true);
$currentCount = count($data['data'] ?? []);

echo "1. Current voyage count: $currentCount\n";

// Create a new voyage
$newVoyage = [
    'id_facture' => 'FRONTEND-TEST-' . time(),
    'date_recu' => date('Y-m-d'),
    'tracteur_matricule' => 'TR-FRONTEND-' . time(),
    'sr_matricule' => 'SR-FRONTEND-' . time(),
    'depart_place_type' => 'Paris',
    'arrive_place_type' => 'Lyon',
    'n_cmr' => 'CMR-FRONTEND-' . time(),
    'montant_achat' => 1000.00,
    'montant_vente' => 1200.00,
    'echeances' => date('Y-m-d', strtotime('+30 days')),
    'modalites_paiement' => 'virement',
    'fournisseur_id' => 1,
    'driver_id' => 2,
    'sous_traitant_id' => 2,
    'vehicle_id' => 1,
    'type_voyage' => 'aller',
    'date_depart' => date('Y-m-d'),
    'heure_depart' => '08:00',
    'cargo_description' => 'Frontend test cargo',
    'weight' => 1000,
    'volume_unit' => 'kg'
];

$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => json_encode($newVoyage)
    ]
]);

$createResponse = file_get_contents('http://localhost:8000/api/test/voyages', false, $context);
$createData = json_decode($createResponse, true);

if ($createData && isset($createData['data'])) {
    echo "2. ✅ Voyage created successfully: " . $createData['data']['id_facture'] . "\n";
    
    // Check new voyage count
    $response = file_get_contents('http://localhost:8000/api/test/voyages');
    $data = json_decode($response, true);
    $newCount = count($data['data'] ?? []);
    
    echo "3. New voyage count: $newCount\n";
    echo "4. Difference: " . ($newCount - $currentCount) . "\n\n";
    
    if ($newCount > $currentCount) {
        echo "✅ Backend API is working correctly - voyage count increased\n";
        echo "❌ Issue is in frontend Vue.js application not refreshing the list\n\n";
        
        echo "=== Frontend Issue Analysis ===\n";
        echo "The problem is likely one of these:\n";
        echo "1. VoyageCreationStepper not emitting 'voyage-created' event properly\n";
        echo "2. VoyageCreationForm not handling the event correctly\n";
        echo "3. App.vue saveVoyage method not being called\n";
        echo "4. App.vue loadVoyages method not being called after save\n";
        echo "5. Vue.js reactivity issue with the voyages array\n\n";
        
        echo "=== Solution ===\n";
        echo "Need to ensure proper event chain:\n";
        echo "VoyageCreationStepper -> emit('voyage-created') -> VoyageCreationForm -> emit('save') -> App.vue -> loadVoyages()\n";
    } else {
        echo "❌ Backend API issue - voyage count did not increase\n";
    }
} else {
    echo "2. ❌ Failed to create voyage\n";
    echo "Response: " . $createResponse . "\n";
}
?>
