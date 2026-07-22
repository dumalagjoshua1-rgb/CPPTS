<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DpwhItemController;
use App\Http\Controllers\TimelineExtensionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [WorkspaceController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('verified')->group(function () {

    Route::prefix('workspace')->name('workspace.')->group(function () {
        // Redirection for old routes or generic workspace access if needed
        // For now, these are replaced by project-specific routes below
    });

    // Workspace Routes
    Route::get('/workspaces/search', [WorkspaceController::class, 'search'])->name('workspaces.search');
    Route::post('/workspaces/{workspace}/join', [WorkspaceController::class, 'requestJoin'])->name('workspaces.join');
    Route::post('/workspaces', [WorkspaceController::class, 'store'])->name('workspaces.store');
    Route::get('/workspaces/{workspace}', [WorkspaceController::class, 'show'])->name('workspaces.show');
    Route::put('/workspaces/{workspace}', [WorkspaceController::class, 'update'])->name('workspaces.update');

    // Workspace Team Routes
    Route::prefix('workspaces/{workspace}')->name('workspace.')->group(function () {
        Route::get('/team-data', [TeamController::class, 'index'])->name('team.data');
        Route::post('/team-members', [TeamController::class, 'store'])->name('team.store');
        Route::get('/accept', [TeamController::class, 'acceptInvite'])->name('team.accept');
        Route::get('/deny', [TeamController::class, 'denyInvite'])->name('team.deny');
    });
    
    // Team Request Approval Routes
    Route::post('/team-members/{member}/approve', [TeamController::class, 'approveRequest'])->name('team.approve');
    Route::post('/team-members/{member}/reject', [TeamController::class, 'rejectRequest'])->name('team.reject');

    // Project Routes
    Route::post('/workspaces/{workspace}/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::post('/projects/{project}/archive-request', [ProjectController::class, 'archiveRequest'])->name('projects.archive-request');
    Route::post('/projects/{project}/archive-approve', [ProjectController::class, 'approveArchive'])->name('projects.archive-approve');
    Route::post('/projects/{project}/unarchive', [ProjectController::class, 'unarchive'])->name('projects.unarchive');

    // Workspace Internal Routes (Project-specific)
    Route::prefix('projects/{project}')->name('workspace.')->group(function () {
        Route::get('/phases', function (App\Models\Project $project) {
            $phases = $project->phases()->with('users')->orderBy('start_date')->get();
            return view('workspace.phases', compact('project', 'phases'));
        })->name('phases');
        Route::get('/phases/{phase}/activity', function (App\Models\Project $project, App\Models\Phase $phase) {
            Illuminate\Support\Facades\Gate::authorize('view', $project);
            return view('workspace.activity', compact('project', 'phase'));
        })->name('activity');
        Route::get('/budget', function (App\Models\Project $project) {
            return view('workspace.budget', compact('project'));
        })->name('budget');
        Route::get('/documents', function (App\Models\Project $project) {
            return view('workspace.documents', compact('project'));
        })->name('documents');
        Route::get('/teams', function (App\Models\Project $project) {
            return redirect()->route('workspaces.show', $project->workspace_id);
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

        Route::get('/phases/{phase}', function (App\Models\Project $project, App\Models\Phase $phase) {
            return redirect()->route('workspace.activity', [$project, $phase]);
        })->name('api.phases.show');

        Route::post('/phases', [App\Http\Controllers\PhaseController::class, 'store'])->name('api.phases.store');
        Route::put('/phases/{phase}', [App\Http\Controllers\PhaseController::class, 'update'])->name('api.phases.update');
        Route::delete('/phases/{phase}', [App\Http\Controllers\PhaseController::class, 'destroy'])->name('api.phases.destroy');
        Route::post('/phases/{phase}/toggle-lock', [App\Http\Controllers\PhaseController::class, 'toggleLock'])->name('api.phases.toggle-lock');

        Route::get('/documents-data', [DocumentController::class, 'index'])->name('documents.data');
        Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::post('/documents/toggle-folder-lock', [DocumentController::class, 'toggleFolderLock'])->name('documents.toggle-folder-lock');
        Route::get('/documents/download-all', [DocumentController::class, 'downloadAll'])->name('documents.download-all');



        Route::get('/reports-data', [ReportController::class, 'index'])->name('reports.data');
        Route::get('/reports-activities', [ReportController::class, 'activities'])->name('reports.activities');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

        Route::prefix('phases/{phase}/extensions')->name('api.extensions.')->group(function () {
            Route::get('/', [TimelineExtensionController::class, 'index'])->name('index');
            Route::post('/', [TimelineExtensionController::class, 'store'])->name('store');
        });
    });

    // Independent Resource Routes
    Route::post('/extensions/{extension}/approve', [TimelineExtensionController::class, 'approve'])->name('api.extensions.approve');
    Route::post('/extensions/{extension}/reject', [TimelineExtensionController::class, 'reject'])->name('api.extensions.reject');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::put('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
    Route::post('/tasks/{task}/progress', [TaskController::class, 'updateProgress'])->name('tasks.progress');
    Route::delete('/tasks/{task}/progress/{update}', [TaskController::class, 'destroyProgress'])->name('tasks.progress.destroy');

    Route::post('/tasks/{task}/approve', [TaskController::class, 'approve'])->name('tasks.approve');
    Route::post('/tasks/{task}/remarks', [TaskController::class, 'addRemark'])->name('tasks.remarks.add');
    Route::get('/projects/{project}/activity/report', [TaskController::class, 'report'])->name('workspace.activity.report');
    Route::get('/projects/{project}/activity/cpm', [TaskController::class, 'cpm'])->name('workspace.activity.cpm');

    Route::delete('/budget-transactions/{transaction}', [BudgetController::class, 'destroy'])->name('budget.destroy');

    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::put('/team-members/{member}', [TeamController::class, 'update'])->name('team.update');
    Route::delete('/team-members/{member}', [TeamController::class, 'destroy'])->name('team.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // DPWH Item Routes
    Route::get('/api/dpwh-items/search', [DpwhItemController::class, 'search'])->name('api.dpwh-items.search');
    Route::get('/api/dpwh-items/volumes', [DpwhItemController::class, 'getVolumes'])->name('api.dpwh-items.volumes');
    Route::get('/api/dpwh-items/divisions', [DpwhItemController::class, 'getDivisions'])->name('api.dpwh-items.divisions');
    Route::get('/api/dpwh-items/parts', [DpwhItemController::class, 'getParts'])->name('api.dpwh-items.parts');
    Route::get('/api/dpwh-items/items', [DpwhItemController::class, 'getItems'])->name('api.dpwh-items.items');
    Route::get('/api/dpwh-items/pay-items', [DpwhItemController::class, 'getPayItems'])->name('api.dpwh-items.pay-items');
    Route::post('/api/dpwh-items/upload', [App\Http\Controllers\DpwhItemController::class, 'upload'])->name('api.dpwh-items.upload');
    // Activity Edit Requests
    Route::post('/tasks/{task}/edit-request', [App\Http\Controllers\ActivityEditRequestController::class, 'store'])->name('workspace.tasks.edit-request');
    Route::post('/edit-requests/{editRequest}/approve', [App\Http\Controllers\ActivityEditRequestController::class, 'approve'])->name('workspace.edit-requests.approve');
    Route::post('/edit-requests/{editRequest}/reject', [App\Http\Controllers\ActivityEditRequestController::class, 'reject'])->name('workspace.edit-requests.reject');
    Route::get('/tasks/{task}/edit-requests', [App\Http\Controllers\ActivityEditRequestController::class, 'index'])->name('workspace.tasks.edit-requests');
    });
});

require __DIR__ . '/auth.php';
