<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $project = App\Models\Project::find(1);
    if ($project) {
        $project->update_frequency = 'daily';
        $project->next_report_due_at = now()->subDays(1); // Set it to yesterday so it triggers
        $project->save();
        echo "Project 1 backdated successfully to test report generation.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
