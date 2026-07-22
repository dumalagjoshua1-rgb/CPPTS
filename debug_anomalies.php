<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "=== anomaly check ===\n";
    $updates = App\Models\TaskUpdate::where('task_id', 2)
        ->where('remarks', 'like', 'System Generated:%')
        ->get();

    echo "Found " . $updates->count() . " system anomalies for task 2.\n";
    foreach ($updates as $u) {
        echo " - ID: " . $u->id . " | Created At: " . $u->created_at . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
