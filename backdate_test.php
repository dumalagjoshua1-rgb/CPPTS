<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $p = App\Models\Project::first();
    if ($p) {
        $p->update(['update_frequency' => 'daily']);
        $t = App\Models\Task::where('project_id', $p->id)->where('status', '!=', 'complete')->first();
        if ($t) {
            $t->update(['last_update_date' => now()->subDays(3)]);
            echo "Successfully backdated Task ID: " . $t->id . " for Project: " . $p->id . "\n";
        } else {
            echo "No incomplete tasks found for project.\n";
        }
    } else {
        echo "No projects found.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
