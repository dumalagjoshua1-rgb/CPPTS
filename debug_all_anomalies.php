<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $anomalies = App\Models\TaskUpdate::where('is_anomaly', true)->get();

    echo "Found " . $anomalies->count() . " total anomalies in the system.\n";
    foreach ($anomalies as $a) {
        echo "- ID: {$a->id} | Task: {$a->task_id} | Score: {$a->anomaly_score} | Remarks: {$a->remarks} | Created: {$a->created_at}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
