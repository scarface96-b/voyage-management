<?php

// Test driver deletion API endpoint
$driverId = 3; // The driver we just created
$url = "http://localhost:8000/api/test/drivers/{$driverId}";

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'DELETE'
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "Error: Could not connect to API\n";
} else {
    echo "Delete Response: " . $result . "\n";
}

// Test getting drivers after deletion
echo "\n--- Testing GET drivers after deletion ---\n";
$getResult = file_get_contents('http://localhost:8000/api/test/drivers');
echo "GET Response: " . $getResult . "\n";
