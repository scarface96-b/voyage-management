<?php

// Simulate the exact API call that Vue.js is making
$url = 'http://localhost:8000/api/test/voyages';

// Data similar to what Vue.js sends
$data = [
    'id_facture' => 'FAC-' . time(),
    'date_recu' => date('Y-m-d'),
    'tracteur_matricule' => 'TR-' . time(),
    'sr_matricule' => 'SR-' . time(),
    'depart_place_type' => 'Paris',
    'arrive_place_type' => 'Lyon',
    'n_cmr' => 'CMR-' . time(),
    'montant_achat' => 1000.00,
    'montant_vente' => 1200.00,
    'echeances' => date('Y-m-d', strtotime('+30 days')),
    'modalites_paiement' => 'virement',
    'fournisseur_id' => 1,
    'driver_id' => 2,
    'sous_traitant_id' => 2,
    'vehicle_id' => 1,
    'type_voyage' => 'aller',
    'date_depart' => '2025-07-17',
    'heure_depart' => '19:20',
    'cargo_description' => 'Transport standard',
    'weight' => 1000,
    'volume_unit' => 'kg',
    'special_refrigerated' => false,
    'special_dangerous' => false,
    'special_fragile' => false,
    'intermediate_stops' => [],
];

echo "=== Testing API Call ===\n";
echo "URL: $url\n";
echo "Data being sent:\n";
print_r($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'X-Requested-With: XMLHttpRequest'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "\n=== API Response ===\n";
echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode === 200 || $httpCode === 201) {
    echo "\n✅ SUCCESS: Voyage created successfully!\n";
} else {
    echo "\n❌ ERROR: API call failed\n";
}
