<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate session
session_start();

// Cek apakah middleware berfungsi
$admin = \App\Models\AdminUser::find(2); // ID superadmin

echo "=== DEBUGGING MIDDLEWARE ===\n\n";
echo "Admin ID: " . $admin->id . "\n";
echo "Admin Username: " . $admin->username . "\n";
echo "Admin Role: " . $admin->role . "\n";
echo "Is Super Admin: " . ($admin->isSuperAdmin() ? 'YES' : 'NO') . "\n";

// Cek middleware logic
$roles = ['super_admin'];
$hasRole = false;

foreach ($roles as $role) {
    echo "Checking role: $role\n";
    if ($admin->role === $role) {
        $hasRole = true;
        echo "  → Match! hasRole = true\n";
        break;
    }
}

echo "\nFinal Result: " . ($hasRole ? 'PASS ✓' : 'FAIL ✗') . "\n";

if (!$hasRole) {
    echo "\n⚠️  Middleware akan reject akses!\n";
} else {
    echo "\n✓ Middleware seharusnya allow akses\n";
}
?>