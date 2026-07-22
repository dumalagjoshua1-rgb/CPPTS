<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Illuminate\Support\Facades\Artisan::call('cppts:check-missed-updates');
    echo Illuminate\Support\Facades\Artisan::output();
} catch (Exception $e) {
    echo "CRASH ERROR: " . $e->getMessage();
}
