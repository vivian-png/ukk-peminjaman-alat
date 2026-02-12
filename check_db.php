<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=ukk_perpustakaan', 'root', '');
    
    echo "Database Connection: OK\n\n";
    
    $tables = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'ukk_perpustakaan'")->fetchAll(PDO::FETCH_OBJ);
    echo "Tables in database:\n";
    if (empty($tables)) {
        echo "  (No tables found)\n";
    } else {
        foreach ($tables as $table) {
            echo "  - " . $table->TABLE_NAME . "\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
