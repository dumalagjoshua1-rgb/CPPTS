<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';

try {
    $spreadsheet = IOFactory::load($filePath);
    $sheet = $spreadsheet->getSheetByName('Sheet1');
    $rows = $sheet->toArray(null, true, true, true);

    echo "Total rows: " . count($rows) . "\n";

    foreach ($rows as $index => $row) {
        $text = implode(' ', array_map('strval', $row));
        if (preg_match('/Volume\s+(II|III)/i', $text) || stripos($text, 'PART ') !== false || stripos($text, 'DIVISION') !== false) {
            echo "Line $index: " . trim($text) . "\n";
        }
        // Also look for things like "Volume 2" or "Volume 3"
        if (preg_match('/Volume\s+\d/i', $text)) {
            echo "Line $index (v-digit): " . trim($text) . "\n";
        }

        if ($index > 10000)
            break;
    }
} catch (Exception $e) {
    die("Error loading spreadsheet: " . $e->getMessage() . "\n");
}
