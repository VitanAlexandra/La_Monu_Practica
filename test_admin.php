<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

// Check if admin user exists
$admin = User::where('is_admin', 1)->first();
if ($admin) {
    echo "Admin user found:\n";
    echo "Email: " . $admin->email . "\n";
    echo "is_admin: " . $admin->is_admin . "\n";
    echo "Password hash exists: " . (!empty($admin->password) ? "Yes" : "No") . "\n";
} else {
    echo "No admin user found.\n";
    echo "Creating admin user...\n";
    
    $user = User::create([
        'name' => 'Admin',
        'email' => 'admin@lamonu.md',
        'password' => bcrypt('password'),
        'is_admin' => 1,
    ]);
    
    echo "Admin user created:\n";
    echo "Email: " . $user->email . "\n";
    echo "is_admin: " . $user->is_admin . "\n";
}
