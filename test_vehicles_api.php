<?php

echo "=== Test de l'API véhicules ===\n";

// Test de l'endpoint vehicles
$url = 'http://localhost:8000/api/test/vehicles';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'X-Requested-With: XMLHttpRequest'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);
    if (isset($data['data'])) {
        echo "\n=== Véhicules trouvés ===\n";
        foreach ($data['data'] as $vehicle) {
            echo "ID: {$vehicle['id']}\n";
            echo "Name: {$vehicle['name']}\n";
            echo "License Plate: " . ($vehicle['license_plate'] ?? 'N/A') . "\n";
            echo "Owner Type: " . ($vehicle['owner_type'] ?? 'N/A') . "\n";
            echo "Owner ID: " . ($vehicle['owner_id'] ?? 'N/A') . "\n";
            echo "---\n";
        }
    }
} else {
    echo "❌ Erreur lors de la récupération des véhicules\n";
}
