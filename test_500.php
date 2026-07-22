<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Project;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

try {
    $project = Project::first();
    if (!$project) {
        echo "No project found\n";
        exit;
    }

    Auth::loginUsingId(1);
    $controller = app(TaskController::class);

    // Mock request
    $request = Request::create("/projects/{$project->id}/tasks", 'GET', ['phase_id' => 1]);
    app()->instance('request', $request);

    echo "Calling TaskController@index for Project {$project->id}...\n";
    $response = $controller->index($project);
    echo "Response Status: " . $response->getStatusCode() . "\n";
    echo "Response Content: \n";
    echo substr($response->getContent(), 0, 500) . "...\n";
    echo "\nDONE\n";
} catch (\Throwable $e) {
    echo "CAUGHT ERROR: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "TRACE: \n" . $e->getTraceAsString() . "\n";
}
