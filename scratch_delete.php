<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$user = \App\Models\User::first();
if ($user) {
    DB::beginTransaction();
    try {
        $user->delete();
        echo "Deleted successfully";
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage();
    }
    DB::rollBack();
} else {
    echo "No users found.";
}
