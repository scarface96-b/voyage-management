<?php

// Test driver creation API endpoint
$url = 'http://localhost:8000/api/test/drivers';

$data = [
    'name' => 'Test Driver',
    'email' => 'test@driver.com',
    'phone' => '+33123456789',
    'license_number' => 'DL123456',
    'license_type' => 'B',
    'status' => 'available'
];

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "Error: Could not connect to API\n";
} else {
    echo "Response: " . $result . "\n";
}

// Test getting drivers
echo "\n--- Testing GET drivers ---\n";
$getResult = file_get_contents('http://localhost:8000/api/test/drivers');
echo "GET Response: " . $getResult . "\n";
