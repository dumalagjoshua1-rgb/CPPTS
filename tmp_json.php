<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

auth()->login(User::find(9));

$response = (new App\Http\Controllers\NotificationController())->index();
file_put_contents('tmp_json_out.txt', json_encode($response->getData(), JSON_PRETTY_PRINT));
