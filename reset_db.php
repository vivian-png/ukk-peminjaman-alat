<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=ukk_perpustakaan', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set foreign key checks off
    echo "Disabling foreign key checks...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // Get all tables
    $tables = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()")->fetchAll(PDO::FETCH_ASSOC);
    
    // Truncate all tables
    echo "Truncating all tables...\n";
    foreach ($tables as $table) {
        $tableName = $table['TABLE_NAME'];
        try {
            $pdo->exec("TRUNCATE TABLE `$tableName`");
            echo "  Truncated: $tableName\n";
        } catch (Exception $e) {
            echo "  Failed to truncate $tableName: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\nDatabase truncated successfully!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
