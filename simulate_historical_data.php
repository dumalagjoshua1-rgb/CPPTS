<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskUpdate;
use App\Models\BudgetTransaction;
use Carbon\Carbon;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\DB;

/**
 * HISTORICAL PROJECT SIMULATION SEEDER
 * ------------------------------------
 * Use this script to encode past project updates for Chapter 4 anomaly testing.
 * The system will calculate anomalies (SV/CV) EXACTLY as they would have been on the `update_date`.
 */

// --- 1. SET YOUR TARGET PROJECT AND TASK ID ---
$projectId = 1; // Replace with your Project ID
$taskId = 1;    // Replace with the Task ID you are updating

// --- 2. DEFINE THE HISTORICAL UPDATES ---
$historicalUpdates = [
    [
        'update_date' => '2023-05-10 14:00:00', // The exact date of this update
        'accomplished_qty' => 10,                 // Qty completed during this specific update
        'actual_amount' => 5000,                  // Money spent during this specific update
        'remarks' => 'Initial progress, slightly delayed due to weather.',
    ],
    [
        'update_date' => '2023-05-17 10:00:00',
        'accomplished_qty' => 20,
        'actual_amount' => 15000,                 // Massive jump in cost
        'remarks' => 'Catch up work, required overtime pay.',
    ],
    [
        'update_date' => '2023-05-24 16:30:00',
        'accomplished_qty' => 5,                  // Very little progress
        'actual_amount' => 8000,                  // High cost
        'remarks' => 'Equipment broke down, bought replacements.',
    ]
];

// ---------------------------------------------------------------------
// DO NOT EDIT BELOW THIS LINE UNLESS YOU KNOW WHAT YOU ARE DOING
// ---------------------------------------------------------------------

try {
    $project = Project::findOrFail($projectId);
    $task = Task::findOrFail($taskId);
    $user_id = $project->created_by ?? 1;

    echo "Simulating historical data for Project: {$project->title} | Task: {$task->title}\n";
    echo "-------------------------------------------------------------------\n";

    DB::beginTransaction();

    foreach ($historicalUpdates as $index => $data) {
        $updateDate = Carbon::parse($data['update_date']);

        $oldProgress = $task->progress;
        $qty = $task->qty > 0 ? $task->qty : 1;

        $newCumulativeQty = $task->cumulative_accomplished_qty + $data['accomplished_qty'];
        $newCumulativeAmount = $task->cumulative_actual_amount + $data['actual_amount'];

        $progressPercent = ($newCumulativeQty / $qty) * 100;
        $progressPercent = min(100, max(0, $progressPercent));

        // --- ML ANOMALY DETECTION (Historical Context) ---
        $isAnomaly = false;
        $anomalyScore = 0.0;

        // Calculate variables EXACTLY as they were on that historical date
        $start = $task->assigned_date ? Carbon::parse($task->assigned_date) : Carbon::parse($project->start_date);
        $due = $task->due_date ? Carbon::parse($task->due_date) : $start->copy()->addDays(7);

        $totalDays = max(1, $start->diffInDays($due));
        // Use $updateDate instead of now()
        $elapsedDays = $start->isAfter($updateDate) ? 0 : $start->diffInDays($updateDate);
        $plannedProgress = min(100, ($elapsedDays / $totalDays) * 100);

        $pv = ($plannedProgress / 100) * ($task->amount ?: 1);
        $ev = ($progressPercent / 100) * ($task->amount ?: 1);
        $ac = $newCumulativeAmount;

        $sv = $ev - $pv;
        $cv = $ev - $ac;
        $prodRatio = $pv > 0 ? ($ev / $pv) : 1.0;
        $progressAdded = $progressPercent - $oldProgress;
        $isCritical = $task->is_sticky_critical ? 'true' : 'false';

        // Python ML Check
        try {
            $pythonCmd = 'py';
            $process = new Process([$pythonCmd, '-c', 'import sys; print(sys.version)']);
            $process->run();
            if (!$process->isSuccessful()) {
                $pythonCmd = 'python';
            }

            $process = new Process([
                $pythonCmd,
                base_path('anomaly_detector.py'),
                $sv,
                $prodRatio,
                $cv,
                $progressAdded,
                $isCritical
            ]);

            $process->run();
            if ($process->isSuccessful()) {
                $output = json_decode($process->getOutput(), true);
                if ($output && isset($output['success']) && $output['success']) {
                    if ($output['is_anomaly']) {
                        $isAnomaly = true;
                        $anomalyScore = $output['anomaly_score'];
                    }
                }
            }
        } catch (\Exception $e) {
            echo "ML Script failed on update #$index: " . $e->getMessage() . "\n";
        }

        // --- Save the Update ---
        $progressAddedPercent = ($data['accomplished_qty'] / $qty) * 100;
        $progressAddedPercent = min(100, max(0, $progressAddedPercent)); // clamp it for Safety

        $update = new TaskUpdate([
            'task_id' => $task->id,
            'user_id' => $user_id,
            'accomplished_qty' => $data['accomplished_qty'],
            'actual_amount' => $data['actual_amount'],
            'progress_added_percent' => $progressAddedPercent,
            'remarks' => $data['remarks'] . " (Simulated for: " . $updateDate->toDateString() . ")",
            'is_anomaly' => $isAnomaly,
            'anomaly_score' => $anomalyScore,
        ]);

        // Force the timestamp to be the historical date
        $update->timestamps = false;
        $update->created_at = $updateDate;
        $update->updated_at = $updateDate;
        $update->save();

        // --- Advance the Task State ---
        $task->timestamps = false;
        $task->cumulative_accomplished_qty = $newCumulativeQty;
        $task->cumulative_actual_amount = $newCumulativeAmount;
        $task->progress = (int) $progressPercent;
        $task->last_update_date = $updateDate;
        $task->updated_at = $updateDate;
        $task->save();

        echo "Update #" . ($index + 1) . " [{$updateDate->toDateString()}]: Added {$data['accomplished_qty']} qty. Cost: {$data['actual_amount']}. Anomaly Triggered? " . ($isAnomaly ? "YES (Score: $anomalyScore)" : "NO") . "\n";
    }

    DB::commit();
    echo "\nSimulation complete. The ML anomalies were generated using the context of the historical dates.\n";

} catch (\Exception $e) {
    DB::rollBack();
    echo "Simulation Failed: " . $e->getMessage() . "\n";
}
