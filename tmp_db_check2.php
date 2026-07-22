<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$items = \App\Models\DpwhItem::whereNotNull('raw_data')
    ->where('raw_data', '!=', '[]')
    ->get(['pay_item_no', 'description', 'unit', 'raw_data']);

$output = "";
$found = 0;
foreach ($items as $item) {
    if (isset($item->raw_data[3]) && !empty(trim($item->raw_data[3]))) {
        $output .= "Pay Item: {$item->pay_item_no}\n";
        $output .= "Description: {$item->description}\n";
        $output .= print_r($item->raw_data, true);
        $output .= "\n-------------------\n";
        $found++;
        if ($found > 10)
            break;
    }
}
$output .= "Found items with index 3: $found\n\n";

$found = 0;
foreach ($items as $item) {
    if (isset($item->raw_data[4]) && !empty(trim($item->raw_data[4]))) {
        $output .= "Pay Item: {$item->pay_item_no}\n";
        $output .= "Description: {$item->description}\n";
        $output .= print_r($item->raw_data, true);
        $output .= "\n-------------------\n";
        $found++;
        if ($found > 10)
            break;
    }
}
$output .= "Found items with index 4: $found\n";

file_put_contents(__DIR__ . '/tmp_db_output2.txt', $output);
