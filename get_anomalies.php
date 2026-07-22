<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $updates = App\Models\TaskUpdate::with('task')->limit(50)->get();

    $anomalies = $updates->where('is_anomaly', 1)->values();
    $normals = $updates->where('is_anomaly', 0)->values();

    echo json_encode([
        'total' => $updates->count(),
        'anomalies_count' => $anomalies->count(),
        'normal_count' => $normals->count(),
        'sample_anomaly' => $anomalies->first(),
        'sample_normal' => $normals->first()
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
