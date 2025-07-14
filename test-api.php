<?php

$url = 'http://localhost/voyage-management/public/test';
$options = [
    'http' => [
        'header' => "Accept: application/json\r\n"
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "Error accessing API\n";
} else {
    echo "API Response:\n";
    echo $result;
}
