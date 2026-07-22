<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $command = new \App\Console\Commands\GenerateMonitoringReports();
    // we just want to run the generatePdfReport method which is protected, so let's call it via reflection
    $project = App\Models\Project::find(1);

    $reflection = new ReflectionClass(get_class($command));
    $method = $reflection->getMethod('generatePdfReport');
    $method->setAccessible(true);

    echo "Attempting to generate PDF for Project {$project->id}...\n";
    $method->invokeArgs($command, [$project]);
    echo "Success!\n";
} catch (Exception $e) {
    echo "CRITICAL ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
