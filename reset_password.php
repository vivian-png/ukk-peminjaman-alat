<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    // Reset semua password
    echo "Mereset password untuk semua user...\n\n";
    
    User::where('email', 'admin@test.com')->update([
        'password' => Hash::make('password')
    ]);
    echo "✅ admin@test.com → password: password\n";
    
    User::where('email', 'siswa@test.com')->update([
        'password' => Hash::make('password')
    ]);
    echo "✅ siswa@test.com → password: password\n";
    
    echo "\nSilakan coba login sekarang!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
