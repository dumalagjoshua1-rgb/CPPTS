<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Users table columns:\n";
echo implode(", ", Schema::getColumnListing('users')) . "\n\n";

$u = App\Models\User::find(1);
if ($u) {
    echo "User 1: " . $u->name . "\n";
    foreach (Schema::getColumnListing('users') as $col) {
        if ($col !== 'password' && $col !== 'remember_token') {
            echo " - $col: " . $u->$col . "\n";
        }
    }
}
