<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Task;
$tasks = Task::all();
$count = 0;
foreach ($tasks as $task) {
    try {
        $task->recalculateProgress();
        $count++;
    } catch (\Exception $e) {
        echo "Error on task {$task->id}: {$e->getMessage()}\n";
    }
}
echo "Recalculated {$count} tasks successfully.\n";
