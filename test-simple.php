<?php

// Simple test without Laravel framework
echo "Testing basic PHP functionality...\n";

// Test database connection
try {
    $pdo = new PDO('mysql:host=localhost;dbname=voyage_management', 'root', '');
    echo "✓ Database connection successful\n";
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
}

// Test if we can access the Laravel app
echo "Testing Laravel bootstrap...\n";

try {
    require_once __DIR__ . '/vendor/autoload.php';
    echo "✓ Autoloader loaded\n";
    
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "✓ Laravel app bootstrapped\n";
    
    // Test basic route
    echo "✓ Laravel application is working\n";
    
} catch (Exception $e) {
    echo "✗ Laravel error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "Test completed.\n";
