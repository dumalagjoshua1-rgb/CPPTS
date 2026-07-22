<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$projects = App\Models\Project::with(['phases.tasks', 'teams.user'])->get();
$dpwh_items = App\Models\DpwhItem::count();

$data = [];
foreach ($projects as $project) {
    $data[] = [
        'id' => $project->id,
        'name' => $project->name,
        'budget' => $project->budget,
        'status' => $project->status,
        'phases' => $project->phases->count(),
        'tasks' => $project->phases->sum(function ($q) {
            return $q->tasks->count(); }),
        'team_size' => $project->teams->count(),
    ];
}

echo json_encode(['projects' => $data, 'total_dpwh_items' => $dpwh_items], JSON_PRETTY_PRINT);
