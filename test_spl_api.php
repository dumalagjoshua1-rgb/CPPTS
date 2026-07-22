<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
use Illuminate\Support\Facades\Auth;

$request = Illuminate\Http\Request::create(
    '/api/test',
    'GET'
);
$app->instance('request', $request);
$kernel->bootstrap();

$task = App\Models\Task::latest()->first();

$request = Illuminate\Http\Request::create(
    "/tasks/{$task->id}",
    'PUT',
    [],
    [],
    [],
    [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json'
    ],
    json_encode([
        'description' => $task->description,
        'status' => $task->status,
        'is_spl' => true,
    ])
);
$request->headers->set('Authorization', 'Bearer ' . env('API_TOKEN')); // Not an API route actually.
// Wait, I can just use internal controller.

$controller = app()->make(App\Http\Controllers\TaskController::class);

// Force login as the task owner
$user = App\Models\User::first();
Auth::login($user);

$updateRequest = App\Http\Requests\UpdateTaskRequest::createFrom($request);
$updateRequest->setContainer($app);
// Bind route parameter
$route = new Illuminate\Routing\Route('PUT', 'tasks/{task}', []);
$route->bind($request);
$route->setParameter('task', $task);
$updateRequest->setRouteResolver(function () use ($route) {
    return $route;
});

try {
    $response = $controller->update($updateRequest, $task);
    echo "Response: " . $response->getContent() . "\n";
    $freshTask = App\Models\Task::find($task->id);
    echo "DB is_spl: " . ($freshTask->is_spl ? '1' : '0') . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
