<?php

$url = 'http://localhost:8000/api/test/voyages';

echo "=== Testing Voyages Endpoint ===\n";
echo "URL: $url\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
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
echo "Response: " . substr($response, 0, 500) . "...\n";

if ($httpCode === 200) {
    echo "\n✅ SUCCESS: Voyages endpoint working!\n";
    $data = json_decode($response, true);
    if (isset($data['data'])) {
        echo "Total voyages: " . count($data['data']) . "\n";
        if (count($data['data']) > 0) {
            echo "Recent voyage: " . $data['data'][0]['id_facture'] . "\n";
        }
    }
} else {
    echo "\n❌ ERROR: Voyages endpoint failed\n";
}
