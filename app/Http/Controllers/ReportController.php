<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    protected function getReportData(Request $request, Project $project)
    {
        $range = $request->query('range', 'all'); // all, daily, weekly, monthly
        $startDate = null;

        if ($range === 'daily') {
            $startDate = now()->startOfDay();
        } elseif ($range === 'weekly') {
            $startDate = now()->startOfWeek();
        } elseif ($range === 'monthly') {
            $startDate = now()->startOfMonth();
        }

        // 1. Budget KPI - Actual Cost vs Budget
        $totalProjectBudget = $project->budget ?: 0;

        $expenseQuery = $project->budgetTransactions()->where('type', 'expense');
        if ($startDate) {
            $expenseQuery->where('date', '>=', $startDate->toDateString());
        }

        $totalActualCost = $expenseQuery->sum('actual_amount');
        $budgetVariance = $totalProjectBudget - $totalActualCost;

        // 2. Task Stats for Distribution and Completion
        $taskQuery = $project->tasks();

        $taskStats = (clone $taskQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        $statusCounts = [
            'todo' => $taskStats['todo'] ?? 0,
            'in_progress' => ($taskStats['in_progress'] ?? 0) + ($taskStats['progress'] ?? 0),
            'review' => $taskStats['review'] ?? 0,
            'complete' => $taskStats['complete'] ?? 0,
        ];

        $totalTasks = array_sum($statusCounts);

        // Completion rate based on the filtered range if applicable
        $completionQuery = (clone $taskQuery)->where('status', 'complete');
        if ($startDate) {
            $completionQuery->where('updated_at', '>=', $startDate);
        }
        $completedTasksInRange = $completionQuery->count();
        $overallCompletedTasks = $statusCounts['complete'];

        // 3. Schedule KPI - Actual Progress vs Planned Progress
        $actualProgress = $project->progress ?: 0;
        $plannedProgress = 0;

        $pStart = $project->start_date ? \Carbon\Carbon::parse($project->start_date) : null;
        $pEnd = $project->end_date ? \Carbon\Carbon::parse($project->end_date) : null;

        // Freeze time to the project end date if it's a historical project
        $now = ($project->is_historical && $pEnd) ? $pEnd : now();

        if ($project->is_historical) {
            $plannedProgress = $actualProgress;
        } elseif ($pStart && $pEnd) {
            $totalDays = max(1, $pStart->diffInDays($pEnd));
            $elapsedDays = $pStart->isAfter($now) ? 0 : $pStart->diffInDays($now);
            $plannedProgress = min(100, (int) round(($elapsedDays / $totalDays) * 100));
        }

        $scheduleVariance = $actualProgress - $plannedProgress;

        // 4. Risks (Overdue and Critical)
        $overdueTasks = $project->tasks()
            ->where('status', '!=', 'complete')
            ->where('due_date', '<', now())
            ->count();

        $stickyCritical = $project->tasks()
            ->where('is_sticky_critical', true)
            ->count();

        return [
            'project_kpis' => [
                'budget_variance' => $budgetVariance,
                'schedule_variance' => $scheduleVariance,
                'actual_progress' => $actualProgress,
                'planned_progress' => $plannedProgress,
                'total_budget' => $totalProjectBudget,
                'total_spent' => $totalActualCost,
                'completed_in_range' => $completedTasksInRange
            ],
            'task_stats' => [
                'total' => $totalTasks,
                'completed' => $overallCompletedTasks,
                'todo' => $statusCounts['todo'],
                'in_progress' => $statusCounts['in_progress'],
                'review' => $statusCounts['review'],
            ],
            'budget_variance' => $budgetVariance,
            'risks' => [
                'overdue' => $overdueTasks,
                'critical' => $stickyCritical,
            ],
            'filters' => [
                'range' => $range,
                'start_date' => $startDate ? $startDate->toDateString() : null
            ]
        ];
    }

    public function index(Request $request, Project $project)
    {
        $this->authorize('view', $project);
        $data = $this->getReportData($request, $project);
        return response()->json($data);
    }

    public function print(Request $request, Project $project)
    {
        $this->authorize('view', $project);
        $data = $this->getReportData($request, $project);
        
        $pdf = Pdf::loadView('workspace.reports_pdf', compact('project', 'data'));
        
        // Remove special characters from filename
        $cleanName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $project->name);
        return $pdf->stream($cleanName . '_Report.pdf');
    }
    public function activities(Request $request, Project $project)
    {
        $this->authorize('view', $project);
        $status = $request->query('status');
        $type = $request->query('type'); // 'overdue', 'critical', 'issues'

        $query = $project->tasks()->with('phase');

        if ($status) {
            if ($status === 'in_progress') {
                $query->whereIn('status', ['in_progress', 'progress']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($type === 'overdue') {
            $query->where('status', '!=', 'complete')->where('due_date', '<', now());
        } elseif ($type === 'critical') {
            $query->where('is_sticky_critical', true);
        } elseif ($type === 'issues') {
            // "Issues" is interpreted as non-completed tasks
            $query->where('status', '!=', 'complete');
        }

        $activities = $query->get()->map(function ($task) {
            return [
                'id' => $task->id,
                'name' => $task->title,
                'phase' => $task->phase ? $task->phase->name : 'N/A',
                'status' => $task->status,
                'progress' => $task->progress,
                'due_date' => $task->due_date ? $task->due_date->format('M d, Y') : 'N/A',
                'is_overdue' => $task->status !== 'complete' && $task->due_date && $task->due_date->isPast(),
                'is_critical' => $task->is_sticky_critical
            ];
        });

        return response()->json($activities);
    }
}
