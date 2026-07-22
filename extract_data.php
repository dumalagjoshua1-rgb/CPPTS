<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TaskUpdate;
use App\Models\Task;

$anomalies = TaskUpdate::where('is_anomaly', 1)
    ->with('task')
    ->get()
    ->map(function($u) {
        return [
            'id' => $u->id,
            'true_label' => 'Anomaly', // Since it's marked as anomaly in DB
            'predicted_label' => 'Anomaly',
            'score' => $u->anomaly_score,
            'type' => $u->anomaly_metrics['type'] ?? 'N/A',
            'task' => $u->task->title ?? 'N/A'
        ];
    });

$normal = TaskUpdate::where('is_anomaly', 0)
    ->with('task')
    ->limit(10)
    ->get()
    ->map(function($u) {
        return [
            'id' => $u->id,
            'true_label' => 'Normal',
            'predicted_label' => 'Normal',
            'score' => $u->anomaly_score,
            'type' => '-',
            'task' => $u->task->title ?? 'N/A'
        ];
    });

$cpm = Task::where('is_sticky_critical', 1)->limit(10)->get()->map(function($t) {
    return [
        'id' => $t->id,
        'title' => $t->title,
        'is_critical' => true
    ];
});
if ($cpm->isEmpty()) {
    $cpm = Task::limit(10)->get()->map(function($t) {
        return [
            'id' => $t->id,
            'title' => $t->title,
            'is_critical' => false
        ];
    });
}

echo json_encode([
    'anomalies' => $anomalies,
    'normal' => $normal,
    'cpm' => $cpm
], JSON_PRETTY_PRINT);
