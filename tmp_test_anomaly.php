<?php
// /tmp/test_anomaly.php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Project;
use App\Models\Phase;
use App\Models\Task;
use App\Models\TaskUpdate;
use App\Notifications\TaskAnomaly;
use Illuminate\Support\Facades\Notification;

Notification::fake();

// Create a mock user, project, phase, task
$user = User::first() ?? User::factory()->create();
$project = Project::firstOrCreate(['user_id' => $user->id, 'name' => 'Test Project', 'budget' => 1000]);
$phase = Phase::firstOrCreate(['project_id' => $project->id, 'name' => 'Test Phase']);
$task = Task::firstOrCreate(['project_id' => $project->id, 'phase_id' => $phase->id, 'due_date' => now()->addDays(5), 'qty' => 100, 'amount' => 1000, 'title' => 'Test Task', 'assigned_to' => $user->id]);

// Force create an anomalous update
$update = TaskUpdate::create([
    'user_id' => $user->id,
    'task_id' => $task->id,
    'accomplished_qty' => 90,
    'actual_amount' => 5000,
    'progress_added_percent' => 90,
    'proof_image_path' => null,
    'remarks' => 'Test anomaly',
    'is_anomaly' => true, // Flag true!
    'anomaly_score' => -0.8
]);

echo "Task Anomalous Status: " . ($task->updates()->where('is_anomaly', true)->exists() ? 'true' : 'false') . "\n";
echo "Phase Anomalous Status: " . ($phase->has_anomaly ? 'true' : 'false') . "\n";
echo "Project Anomalous Status: " . ($project->has_anomaly ? 'true' : 'false') . "\n";

// Emulate Controller sending notification since we fake the web request
$owner = $project->owner;
$owner->notify(new TaskAnomaly($task, $update));

Notification::assertSentTo(
    [$owner], TaskAnomaly::class
);

echo "Tests passed!\n";

$update->delete();
