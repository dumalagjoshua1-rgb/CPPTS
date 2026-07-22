<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Models\TaskUpdate;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckMissedUpdates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cppts:check-missed-updates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for active tasks that missed their update frequency and flags them as anomalies.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting missed updates check...');
        $anomalyCount = 0;

        // Get all active projects. The status in DB is "complete" not "completed".
        $projects = Project::where('status', '!=', 'complete')->get();

        foreach ($projects as $project) {
            $frequency = $project->update_frequency; // daily, weekly, biweekly, monthly
            if (!$frequency) {
                continue;
            }

            // Determine the maximum allowed hours without an update
            $maxHours = $this->getMaxHoursForFrequency($frequency);

            // Get all incomplete tasks for this project
            $tasks = Task::where('project_id', $project->id)
                ->where('status', '!=', 'complete')
                ->where('status', '!=', 'review')
                ->get();

            foreach ($tasks as $task) {
                // Determine the baseline date to check against
                $lastActivityDate = $task->last_update_date ? Carbon::parse($task->last_update_date) : Carbon::parse($task->created_at);
                $hoursSinceLastActivity = $lastActivityDate->diffInHours(now());

                if ($hoursSinceLastActivity > $maxHours) {
                    // This task has missed its update window!

                    // Check if we already logged an anomaly for today to prevent spamming
                    $existingSystemAnomalyToday = TaskUpdate::where('task_id', $task->id)
                        ->where('remarks', 'like', 'System Generated:%')
                        ->whereDate('created_at', now()->toDateString())
                        ->exists();

                    if (!$existingSystemAnomalyToday) {
                        // Create the anomaly record. Use project creator or fallback to ID 1 to satisfy foreign key.
                        $fallbackUserId = $project->created_by ?? 1;

                        try {
                            TaskUpdate::create([
                                'task_id' => $task->id,
                                'user_id' => $fallbackUserId, // System generated constraint fix
                                'accomplished_qty' => 0,
                                'actual_amount' => 0,
                                'progress_added_percent' => 0,
                                'remarks' => "System Generated: Missed Mandatory Update Deadline ({$frequency})",
                                'is_anomaly' => true,
                                'anomaly_score' => -1.0, // Extremely negative score for total non-compliance
                            ]);

                            $anomalyCount++;
                            $this->line("Flagged Anomaly: Task ID {$task->id} in Project '{$project->title}' missed its {$frequency} update window (Hours since active: {$hoursSinceLastActivity}).");
                        } catch (\Exception $e) {
                            $this->error("Failed to insert task anomaly for Task {$task->id}: " . $e->getMessage());
                        }
                    }
                }
            }
        }

        $this->info("Completed missed updates check. Generated {$anomalyCount} new anomalies.");
        Log::info("cppts:check-missed-updates completed. Generated {$anomalyCount} anomalies.");
    }

    private function getMaxHoursForFrequency($frequency)
    {
        switch ($frequency) {
            case 'daily':
                return 24;
            case 'weekly':
                return 168; // 7 days * 24 hours
            case 'biweekly':
                return 336; // 14 days * 24 hours
            case 'monthly':
                return 720; // 30 days * 24 hours
            default:
                return 168; // fallback to weekly
        }
    }
}
