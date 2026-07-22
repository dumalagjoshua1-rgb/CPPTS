<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
if (!file_exists($filePath)) {
    die("File not found at: $filePath\n");
}

try {
    $spreadsheet = IOFactory::load($filePath);
    $sheetNames = $spreadsheet->getSheetNames();
    foreach ($sheetNames as $index => $name) {
        echo "[$index] $name\n";
    }
} catch (Exception $e) {
    die("Error loading spreadsheet: " . $e->getMessage() . "\n");
}
