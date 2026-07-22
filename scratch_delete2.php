<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;

$user = User::has('projects')->first();
if (!$user) {
    $user = User::first(); // Fallback
}

if ($user) {
    DB::beginTransaction();
    try {
        $user->delete();
        echo "Deleted user " . $user->id . " successfully";
    } catch (\Exception $e) {
        echo "Error deleting user " . $user->id . ": " . $e->getMessage();
    }
    DB::rollBack();
} else {
    echo "No users found.";
}
