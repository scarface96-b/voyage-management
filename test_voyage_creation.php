<?php

// Test voyage creation API endpoint
$url = 'http://localhost:8000/api/test/voyages';

$testData = [
    'id_facture' => 'FAC-' . date('YmdHis'),
    'date_recu' => date('Y-m-d'),
    'tracteur_matricule' => 'TR-123',
    'sr_matricule' => 'SR-456',
    'depart_place_type' => 'Paris',
    'arrive_place_type' => 'Lyon',
    'fournisseur_id' => 1,
    'driver_id' => 4,
    'sous_traitant_id' => 4,
    'vehicle_id' => 3,
    'type_voyage' => 'aller',
    'n_cmr' => 'CMR-' . date('YmdHis'),
    'montant_achat' => 1000.00,
    'montant_vente' => 1200.00,
    'echeances' => date('Y-m-d', strtotime('+30 days')),
    'modalites_paiement' => 'virement',
    'date_depart' => '2025-01-15',
    'heure_depart' => '08:00',
    'cargo_description' => 'Test cargo',
    'weight' => 1500,
    'volume_unit' => 'kg',
    'special_refrigerated' => false,
    'special_dangerous' => false,
    'special_fragile' => false,
    'intermediate_stops' => []
];

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($testData)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "Error: Could not create voyage\n";
    echo "HTTP Response Headers:\n";
    print_r($http_response_header);
} else {
    echo "Success! Voyage created:\n";
    echo $result . "\n";
    
    $response = json_decode($result, true);
    if (isset($response['data'])) {
        echo "\nVoyage ID: " . $response['data']['id'] . "\n";
        echo "Invoice Number: " . $response['data']['id_facture'] . "\n";
        echo "Driver ID: " . $response['data']['driver_id'] . "\n";
        echo "Status: " . $response['data']['status'] . "\n";
    }
}
