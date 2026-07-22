<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Carbon\Carbon;

try {
    $t = App\Models\Task::find(2);
    if ($t) {
        $lastActivityDate = $t->last_update_date ? Carbon::parse($t->last_update_date) : Carbon::parse($t->created_at);
        $daysSinceLastActivity = $lastActivityDate->diffInDays(now());

        echo "Task ID: " . $t->id . "\n";
        echo "Status: " . $t->status . "\n";
        echo "Last Update Date (Raw): " . $t->last_update_date . "\n";
        echo "Created At (Raw): " . $t->created_at . "\n";
        echo "Parsed Baseline Date: " . $lastActivityDate->toDateTimeString() . "\n";
        echo "Now: " . now()->toDateTimeString() . "\n";
        echo "Calculated Days Diff: " . $daysSinceLastActivity . "\n";
    } else {
        echo "Task 2 not found.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
