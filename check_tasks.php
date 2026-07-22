<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Task;
$task = Task::find(58);
if ($task) {
    file_put_contents('c:/laragon/www/CPPTS/cppts-app/task_58.json', json_encode($task->toArray(), JSON_PRETTY_PRINT));
    echo "Written task 58 to task_58.json";
} else {
    echo "Task 58 not found";
}
