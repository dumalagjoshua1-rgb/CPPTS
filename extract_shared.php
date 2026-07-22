<?php

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
$zip = new ZipArchive();
if ($zip->open($filePath) === TRUE) {
    if ($content = $zip->getFromName('xl/sharedStrings.xml')) {
        file_put_contents('shared_strings_raw.xml', substr($content, 0, 10000));
        echo "Extracted shared_strings_raw.xml (first 10000 bytes)\n";
    }
    $zip->close();
} else {
    echo "Failed to open zip\n";
}
