<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Carbon\Carbon;

try {
    $t = App\Models\Task::find(2);
    if ($t) {
        $lastActivityDate = $t->last_update_date ? Carbon::parse($t->last_update_date) : Carbon::parse($t->created_at);
        $hoursSinceLastActivity = $lastActivityDate->diffInHours(now());

        echo "Task ID: " . $t->id . "\n";
        echo "Parsed Baseline Date: " . $lastActivityDate->toDateTimeString() . "\n";
        echo "Now: " . now()->toDateTimeString() . "\n";
        echo "Calculated Hours Diff: " . $hoursSinceLastActivity . "\n";
        echo "Project Frequency: " . $t->project->update_frequency . "\n";

        // Let's also check existing anomalies
        $existing = App\Models\TaskUpdate::where('task_id', $t->id)
            ->where('remarks', 'like', 'System Generated:%')
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        echo "Existing Anomaly Today? " . ($existing ? 'Yes' : 'No') . "\n";

    } else {
        echo "Task 2 not found.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
