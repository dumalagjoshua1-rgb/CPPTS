<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;

class ReportController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorize('view', $project);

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
        $now = now();

        if ($pStart && $pEnd) {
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

        return response()->json([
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
        ]);
    }
}
