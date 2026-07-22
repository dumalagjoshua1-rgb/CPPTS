<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c = App\Models\TeamMember::where('user_id', 15)->first();
echo "Role: {$c->role}\n";
echo "Permissions: " . json_encode($c->permissions) . "\n";
