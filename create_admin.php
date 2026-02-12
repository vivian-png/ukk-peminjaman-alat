<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    // Cek user yang ada
    $users = User::all();
    echo "Users dalam database: " . $users->count() . "\n";
    
    if ($users->count() === 0) {
        echo "\nMembuat user admin default...\n";
        
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'librarian'
        ]);
        
        echo "✅ Admin user created!\n";
        echo "Email: admin@test.com\n";
        echo "Password: password\n";
    } else {
        echo "\nUser yang ada:\n";
        foreach ($users as $user) {
            echo "  - {$user->email} ({$user->role})\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
