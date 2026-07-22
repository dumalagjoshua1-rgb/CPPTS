<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
if (!file_exists($filePath)) {
    die("File not found at: $filePath\n");
}

try {
    $spreadsheet = IOFactory::load($filePath);
    $sheet = $spreadsheet->getSheetByName('Append1');
    if (!$sheet)
        die("Sheet Append1 not found\n");
    $rows = $sheet->toArray(null, true, true, true);

    $count = 0;
    foreach ($rows as $row) {
        echo implode("\t| ", array_map(fn($v) => (string) $v, $row)) . "\n";
        $count++;
        if ($count > 50)
            break;
    }
} catch (Exception $e) {
    die("Error loading spreadsheet: " . $e->getMessage() . "\n");
}
