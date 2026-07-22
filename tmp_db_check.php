<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$items = \App\Models\DpwhItem::whereNotNull('raw_data')
    ->where('raw_data', '!=', '[]')
    ->skip(150)
    ->take(20)
    ->get(['pay_item_no', 'description', 'unit', 'raw_data']);

$output = "";
foreach ($items as $item) {
    if (count($item->raw_data) > 3) {
        $output .= "Pay Item: {$item->pay_item_no}\n";
        $output .= "Description: {$item->description}\n";
        $output .= "Unit: {$item->unit}\n";
        $output .= print_r($item->raw_data, true);
        $output .= "\n-------------------\n";
    }
}
file_put_contents(__DIR__ . '/tmp_db_output.txt', $output);
