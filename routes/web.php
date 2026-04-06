<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ProjectController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('workspace')->name('workspace.')->group(function () {
        // Redirection for old routes or generic workspace access if needed
        // For now, these are replaced by project-specific routes below
    });

    // Project Routes
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    // Workspace Routes (Project-specific)
    Route::prefix('projects/{project}')->name('workspace.')->group(function () {
        Route::get('/activity', function (App\Models\Project $project) {
            return view('workspace.activity', compact('project'));
        })->name('activity');
        Route::get('/budget', function (App\Models\Project $project) {
            return view('workspace.budget', compact('project'));
        })->name('budget');
        Route::get('/documents', function (App\Models\Project $project) {
            return view('workspace.documents', compact('project'));
        })->name('documents');
        Route::get('/teams', function (App\Models\Project $project) {
            return view('workspace.teams', compact('project'));
        })->name('teams');
        Route::get('/reports', function (App\Models\Project $project) {
            return view('workspace.reports', compact('project'));
        })->name('reports');

        // Data API Routes (using session auth)
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

        Route::get('/budget-data', [BudgetController::class, 'index'])->name('budget.data');
        Route::get('/budget-report', [BudgetController::class, 'report'])->name('budget.report');
        Route::post('/budget-transactions', [BudgetController::class, 'store'])->name('budget.store');

        Route::get('/documents-data', [DocumentController::class, 'index'])->name('documents.data');
        Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/download-all', [DocumentController::class, 'downloadAll'])->name('documents.download-all');

        Route::get('/team-data', [TeamController::class, 'index'])->name('team.data');
        Route::post('/team-members', [TeamController::class, 'store'])->name('team.store');
        Route::get('/accept', [TeamController::class, 'acceptInvite'])->name('team.accept');

        Route::get('/reports-data', [ReportController::class, 'index'])->name('reports.data');
    });

    // Independent Resource Routes
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::put('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
    Route::post('/tasks/{task}/progress', [TaskController::class, 'updateProgress'])->name('tasks.progress');
    Route::post('/tasks/{task}/approve', [TaskController::class, 'approve'])->name('tasks.approve');
    Route::get('/projects/{project}/activity/report', [TaskController::class, 'report'])->name('workspace.activity.report');
    Route::get('/projects/{project}/activity/cpm', [TaskController::class, 'cpm'])->name('workspace.activity.cpm');

    Route::delete('/budget-transactions/{transaction}', [BudgetController::class, 'destroy'])->name('budget.destroy');

    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::put('/team-members/{member}', [TeamController::class, 'update'])->name('team.update');
    Route::delete('/team-members/{member}', [TeamController::class, 'destroy'])->name('team.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

require __DIR__ . '/auth.php';
