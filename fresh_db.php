<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connecting to MySQL without database selection...OK\n\n";
    
    // Drop database
    echo "Dropping database ukk_perpustakaan...\n";
    $pdo->exec("DROP DATABASE IF EXISTS ukk_perpustakaan");
    
    // Create database
    echo "Creating database ukk_perpustakaan...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS ukk_perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "\nDatabase successfully reset!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    var_dump($e);
}
