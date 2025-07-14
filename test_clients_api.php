<?php

echo "=== Test de l'API clients ===\n";

// Test de l'endpoint clients
$url = 'http://localhost:8000/api/test/clients';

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
        echo "\n=== Clients trouvés ===\n";
        foreach ($data['data'] as $client) {
            echo "ID: {$client['id']}\n";
            echo "Name: {$client['name']}\n";
            echo "Email: " . ($client['email'] ?? 'N/A') . "\n";
            echo "---\n";
        }
    }
} else {
    echo "❌ Erreur lors de la récupération des clients\n";
}
