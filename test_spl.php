<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$task = App\Models\Task::latest()->first();
if ($task) {
    echo "Task ID: {$task->id}\n";
    $task->is_spl = true;
    $task->save();

    $freshTask = App\Models\Task::find($task->id);
    echo "Is SPL: " . ($freshTask->is_spl ? 'true' : 'false') . "\n";
} else {
    echo "No task found\n";
}
