<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    $user = User::firstOrCreate(
        ['email' => 'test@example.com'],
        ['name' => 'Automated Tester', 'password' => Hash::make('Password123!')]
    );

    // Force update password just in case it already existed
    $user->update(['password' => Hash::make('Password123!')]);

    echo "Test user created/updated successfully. Email: test@example.com, Password: Password123!\n";
} catch (\Exception $e) {
    echo "Error setting up test user: " . $e->getMessage() . "\n";
}
