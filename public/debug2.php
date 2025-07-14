<?php

// Simple debug script to test Laravel web execution
echo "Content-Type: text/html\n\n";
echo "<h1>Laravel Debug 2</h1>";

try {
    echo "<p>Starting Laravel bootstrap...</p>";
    
    // Set up the same environment as index.php
    define('LARAVEL_START', microtime(true));
    
    // Register the Composer autoloader...
    require __DIR__.'/../vendor/autoload.php';
    echo "<p>✓ Autoloader loaded</p>";
    
    // Bootstrap Laravel and get the application instance
    $app = require_once __DIR__.'/../bootstrap/app.php';
    echo "<p>✓ Laravel app bootstrapped</p>";
    
    // Create a request instance
    $request = Illuminate\Http\Request::capture();
    
    // Handle the request through the kernel
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $response = $kernel->handle($request);
    
    echo "<p>✓ Request handled successfully</p>";
    
    // Test basic functionality
    echo "<p>App environment: " . $app->environment() . "</p>";
    
    echo "<p>✅ Laravel is working correctly!</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
} catch (Error $e) {
    echo "<p>❌ Fatal Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
