<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $command = new \App\Console\Commands\GenerateMonitoringReports();
    $project = App\Models\Project::find(1);

    $reflection = new ReflectionClass(get_class($command));
    $method = $reflection->getMethod('generatePdfReport');
    $method->setAccessible(true);

    echo "Attempting to generate PDF for Project {$project->id}...\n";
    $method->invokeArgs($command, [$project]);
    echo "Success!\n";
} catch (\Throwable $e) {
    file_put_contents('debug_pdf_error.log', "CRITICAL ERROR: " . $e->getMessage() . "\n\n" . $e->getTraceAsString());
    echo "Saved error log to debug_pdf_error.log\n";
}
