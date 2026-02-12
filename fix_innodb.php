<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=ukk_perpustakaan', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Removing InnoDB file-per-table references...\n";
    
    // Get all tables
    $tables = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND ENGINE='InnoDB'")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Found " . count($tables) . " InnoDB tables\n\n";
    
    foreach ($tables as $table) {
        $tableName = $table['TABLE_NAME'];
        try {
            $pdo->exec("ALTER TABLE `$tableName` ENGINE=MyISAM");
            echo "  Converted to MyISAM: $tableName\n";
            $pdo->exec("DROP TABLE `$tableName`");
            echo "  Dropped: $tableName\n";
        } catch (Exception $e) {
            echo "  Error with $tableName: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\nNow you can retry migration!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
