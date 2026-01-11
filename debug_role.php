<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Cek user superadmin
$admin = \App\Models\AdminUser::where('username', 'superadmin')->first();

echo "User Found: " . ($admin ? 'YES' : 'NO') . "\n";

if ($admin) {
    echo "ID: " . $admin->id . "\n";
    echo "Username: " . $admin->username . "\n";
    echo "Role: " . $admin->role . "\n";
    echo "Is Super Admin: " . ($admin->isSuperAdmin() ? 'YES' : 'NO') . "\n";
}

// Update jika role salah
if ($admin && $admin->role !== 'super_admin') {
    echo "\nUpdating role to super_admin...\n";
    $admin->update(['role' => 'super_admin']);
    echo "Updated!\n";
}
?>