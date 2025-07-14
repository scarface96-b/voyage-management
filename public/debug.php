<?php

// Debug script to test Laravel web execution
echo "Content-Type: text/html\n\n";
echo "<h1>Laravel Debug</h1>";

try {
    echo "<p>Starting Laravel bootstrap...</p>";
    
    // Set up the same environment as index.php
    define('LARAVEL_START', microtime(true));
    
    // Register the Composer autoloader...
    require __DIR__.'/../vendor/autoload.php';
    echo "<p>✓ Autoloader loaded</p>";
    
    // Bootstrap Laravel
    $app = require_once __DIR__.'/../bootstrap/app.php';
    echo "<p>✓ Laravel app bootstrapped</p>";
    
    // Boot the application
    $app->boot();
    echo "<p>✓ Laravel app booted</p>";
    
    // Try to get a simple config value using app instance
    $config = $app['config']->get('cache.default');
    echo "<p>Cache driver from config: " . $config . "</p>";
    
    // Try to use cache
    $cache = $app['cache'];
    echo "<p>✓ Cache service loaded</p>";
    
    // Test cache functionality
    $cache->put('test_key', 'test_value', 60);
    $value = $cache->get('test_key');
    echo "<p>Cache test: " . $value . "</p>";
    
    echo "<p>✅ Laravel is working correctly!</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
} catch (Error $e) {
    echo "<p>❌ Fatal Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
