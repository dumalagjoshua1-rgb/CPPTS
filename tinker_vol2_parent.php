<?php
// Our previous seed created B.5 directly, which is a Pay Item (because item_no and pay_item_no were the same).
// The system needs an overarching Item No (like "B") to show up in Step 4.
App\Models\DpwhItem::create([
    'item_no' => 'B',
    'pay_item_no' => null,
    'volume' => 'II',
    'part' => 'B',
    'item_title' => 'Other General Requirements',
    'description' => 'Other General Requirements Parent node',
    'unit' => null,
    'raw_data' => []
]);
echo "Created Volume II Parent Part B.";
