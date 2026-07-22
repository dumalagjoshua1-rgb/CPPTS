<?php
App\Models\DpwhItem::create([
    'item_no' => 'A.1.1(1)',
    'pay_item_no' => 'A.1.1(1)',
    'volume' => 'III',
    'part' => 'A',
    'item_title' => 'Dummy DPWH Item',
    'description' => 'Dummy Description',
    'unit' => 'lot',
    'raw_data' => []
]);
echo "Created dummy DPWH item.";
