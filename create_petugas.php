<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    echo "Membuat user petugas...\n\n";
    
    // Cek apakah petugas sudah ada
    $petugas = User::where('email', 'petugas@test.com')->first();
    
    if (!$petugas) {
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@test.com',
            'password' => Hash::make('password'),
            'role' => 'petugas'
        ]);
        echo "✅ Petugas user created!\n";
    } else {
        echo "⚠️  Petugas user sudah ada\n";
    }
    
    echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "📊 DAFTAR USER:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    $users = User::orderBy('role')->get();
    foreach ($users as $user) {
        $roleEmoji = match($user->role) {
            'admin' => '👨‍💼',
            'petugas' => '👷',
            'siswa' => '👨‍🎓',
            default => '❓'
        };
        echo "{$roleEmoji} {$user->role}\n";
        echo "   Email: {$user->email}\n";
        echo "   Password: password\n\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
