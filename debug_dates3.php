<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Carbon\Carbon;

try {
    $project = App\Models\Project::find(1);

    $tasks = App\Models\Task::where('project_id', $project->id)
        ->where('status', '!=', 'complete')
        ->where('status', '!=', 'review')
        ->get();

    echo "Query found " . $tasks->count() . " tasks.\n";

    foreach ($tasks as $task) {
        $lastActivityDate = $task->last_update_date ? Carbon::parse($task->last_update_date) : Carbon::parse($task->created_at);
        $hoursSinceLastActivity = $lastActivityDate->diffInHours(now());

        echo "Task " . $task->id . " -> Hours: " . $hoursSinceLastActivity . " (Max allowed: 24). ";

        if ($hoursSinceLastActivity > 24) {
            echo "WOULD TRIGGER ANOMALY BLOCK.\n";

            $existingSystemAnomalyToday = App\Models\TaskUpdate::where('task_id', $task->id)
                ->where('remarks', 'like', 'System Generated:%')
                ->whereDate('created_at', now()->toDateString())
                ->exists();
            echo "   -> Existing today? " . ($existingSystemAnomalyToday ? 'Yes' : 'No') . "\n";

            $fallbackUserId = $project->created_by ?? 1;
            echo "   -> Will insert with user_id: " . $fallbackUserId . "\n";
        } else {
            echo "Under limit.\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
