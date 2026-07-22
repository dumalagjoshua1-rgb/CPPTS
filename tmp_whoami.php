<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TaskUpdate;

$latestUpdate = TaskUpdate::latest()->first();

$taskId = $latestUpdate->task_id;
$task = \App\Models\Task::find($taskId);

echo "Update User ID: {$latestUpdate->user_id}\n";
echo "Task Assigned To: " . ($task->assigned_to ?? 'null') . "\n";
echo "Project Owner ID: " . ($task->project->user_id ?? 'null') . "\n";
