<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;
use App\Models\Document;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GenerateMonitoringReports extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cppts:generate-monitoring-reports';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates PDF progress and CPM snapshots for projects based on their update frequency.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting automated monitoring report generation...');
        $reportCount = 0;

        // Get active projects that have an update_frequency set
        $projects = Project::where('status', '!=', 'complete')
            ->whereNotNull('update_frequency')
            ->get();

        foreach ($projects as $project) {

            // Check if a report is due based on next_report_due_at
            // If next_report_due_at is null, calculate it and skip generation for now
            if (!$project->next_report_due_at) {
                $project->next_report_due_at = $this->calculateNextDueDate(now(), $project->update_frequency);
                $project->save();
                continue;
            }

            $dueDate = Carbon::parse($project->next_report_due_at);

            // If the current time has passed the due date
            if (now()->greaterThanOrEqualTo($dueDate)) {
                $this->info("Generating report for project: {$project->title}");

                try {
                    $this->generatePdfReport($project);

                    // Advance to next due date
                    $project->next_report_due_at = $this->calculateNextDueDate(now(), $project->update_frequency);
                    $project->save();

                    $reportCount++;
                } catch (\Exception $e) {
                    $this->error("Failed to generate report for project {$project->id}: " . $e->getMessage());
                    Log::error("Report generation failed for project {$project->id}: " . $e->getMessage());
                }
            }
        }

        $this->info("Generated {$reportCount} monitoring reports.");
    }

    private function generatePdfReport(Project $project)
    {
        // 1. Prepare data for the report
        $tasks = $project->tasks()->with(['assignedUser'])->orderBy('order')->get();

        $data = [
            'project' => $project,
            'tasks' => $tasks,
            'reportDate' => now()->format('Y-m-d H:i:s'),
            'frequency' => ucfirst($project->update_frequency)
        ];

        // 2. Load the view and generate PDF using the fully qualified Facade
        $pdf = Pdf::loadView('pdf.monitoring_report', $data)
            ->setPaper('a4', 'landscape');

        // 3. Save the PDF file to storage disk
        $filename = "monitoring_reports/Project_{$project->id}_Report_" . now()->format('Ymd_Hi') . ".pdf";
        Storage::disk('public')->put($filename, $pdf->output());

        // 4. Save record to `documents` table safely handling strict column rules.
        Document::create([
            'project_id' => $project->id,
            'uploaded_by' => $project->created_by ?? 1, // Fallback to system admin
            'name' => "Automated {$project->update_frequency} Monitoring Report",
            'file_path' => $filename,
            'folder' => 'Monitoring', // Directly assigning to the Monitoring interface block
            'file_size' => Storage::disk('public')->size($filename),
            'file_type' => 'application/pdf'
        ]);
    }

    private function calculateNextDueDate(Carbon $referenceDate, $frequency)
    {
        // Set to end of the designated period (e.g. 11:59PM)
        $date = $referenceDate->copy()->endOfDay();

        switch ($frequency) {
            case 'daily':
                return $date->addDay();
            case 'weekly':
                return $date->addWeek();
            case 'biweekly':
                return $date->addWeeks(2);
            case 'monthly':
                return $date->addMonth();
            default:
                return $date->addWeek();
        }
    }
}
