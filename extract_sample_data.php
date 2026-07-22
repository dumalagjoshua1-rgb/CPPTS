<?php

use App\Models\Task;
use App\Models\TaskUpdate;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tasks = Task::with(['updates' => function($q) {
    $q->latest()->limit(2);
}])->has('updates')->limit(10)->get();

$output = "| Date | Item No | Activity Title | Prev % | Current % | Variance | Remarks | Anomaly? |\n";
$output .= "| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |\n";

foreach ($tasks as $task) {
    foreach ($task->updates as $update) {
        $variance = $update->current_progress - $update->previous_progress;
        $varianceStr = ($variance > 0 ? '+' : '') . $variance . '%';
        $itemNo = $task->item_no ?? 'N/A';
        $title = mb_strimwidth($task->title, 0, 30, "...");
        $remarks = $update->remarks ? mb_strimwidth($update->remarks, 0, 25, "...") : 'None';
        $isAnomaly = $update->is_anomaly ? 'Yes' : 'No';
        
        $output .= "| " . $update->created_at->toDateString() . " | " . $itemNo . " | " . $title . " | " . $update->previous_progress . "% | " . $update->current_progress . "% | " . $varianceStr . " | " . $remarks . " | " . $isAnomaly . " |\n";
    }
}

file_put_contents('sample_dataset_output.md', $output);
echo "Data written to sample_dataset_output.md\n";
