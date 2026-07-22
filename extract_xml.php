<?php

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
$zip = new ZipArchive();
if ($zip->open($filePath) === TRUE) {
    if ($content = $zip->getFromName('xl/worksheets/sheet1.xml')) {
        file_put_contents('sheet1_raw.xml', substr($content, 0, 5000));
        echo "Extracted sheet1_raw.xml (first 5000 bytes)\n";
    }
    if ($content = $zip->getFromName('xl/worksheets/sheet2.xml')) {
        file_put_contents('sheet2_raw.xml', substr($content, 0, 5000));
        echo "Extracted sheet2_raw.xml (first 5000 bytes)\n";
    }
    $zip->close();
} else {
    echo "Failed to open zip\n";
}
