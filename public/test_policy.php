<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$user = App\Models\User::first();
$project = App\Models\Project::first();

echo "User ID: {$user->id}\n";
echo "Project User ID: {$project->user_id}\n";
$membership = $project->teamMembers()->where('user_id', $user->id)->first();
echo "Membership: " . ($membership ? "Yes, Role: {$membership->role}" : "No") . "\n";
echo "Task create policy: " . ($user->can('create', [App\Models\Task::class, $project]) ? "TRUE" : "FALSE") . "\n";
echo "Phase create policy: " . ($user->can('create', [App\Models\Phase::class, $project]) ? "TRUE" : "FALSE") . "\n";
