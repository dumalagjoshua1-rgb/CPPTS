<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TaskUpdate;
use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;

$out = "";
$latestUpdates = TaskUpdate::latest()->take(5)->get();
$out .= "--- LATEST 5 TASK UPDATES ---\n";
foreach($latestUpdates as $update) {
    // Only fetch necessary fields to keep output small
    $out .= "ID: {$update->id} | is_anom: " . ($update->is_anomaly ? 'yes' : 'no') . " | score: {$update->anomaly_score}\n";
}

$latestNotifications = DatabaseNotification::latest()->take(5)->get();
$out .= "\n--- LATEST 5 NOTIFICATIONS ---\n";
foreach($latestNotifications as $notif) {
    $out .= "ID: {$notif->id} | Type: " . class_basename($notif->type) . " | To: {$notif->notifiable_id} | Data: " . json_encode($notif->data) . "\n";
}

file_put_contents('diag_out_clean.txt', $out);
