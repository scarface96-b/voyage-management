<?php

$url = 'http://localhost:8000/api/test/users';

echo "=== Testing Users Endpoint ===\n";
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
echo "Response: $response\n";

if ($httpCode === 200) {
    echo "\n✅ SUCCESS: Users endpoint working!\n";
    $data = json_decode($response, true);
    if (isset($data['data'])) {
        echo "Available users:\n";
        foreach ($data['data'] as $user) {
            echo "- ID: {$user['id']}, Name: {$user['name']}\n";
        }
    }
} else {
    echo "\n❌ ERROR: Users endpoint failed\n";
}
