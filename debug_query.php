<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $projects = App\Models\Project::where('status', '!=', 'completed')->get();
    echo "Found " . $projects->count() . " active projects.\n";

    foreach ($projects as $project) {
        $tasks = App\Models\Task::where('project_id', $project->id)
            ->where('status', '!=', 'complete')
            ->where('status', '!=', 'review')
            ->get();

        echo "Project ID " . $project->id . " has " . $tasks->count() . " valid tasks to check.\n";
        foreach ($tasks as $t) {
            echo " - Task ID " . $t->id . " (Status: " . $t->status . ")\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
