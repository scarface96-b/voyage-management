<?php

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=voyage_management",
        "root",
        ""
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connection successful!\n";
    
    // Test queries
    $roleCount = $pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn();
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $voyageCount = $pdo->query("SELECT COUNT(*) FROM voyages")->fetchColumn();
    
    echo "Statistics:\n";
    echo "- Roles: {$roleCount}\n";
    echo "- Users: {$userCount}\n";
    echo "- Voyages: {$voyageCount}\n";
    
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
