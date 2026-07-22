<?php

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
$zip = new ZipArchive();
if ($zip->open($filePath) === TRUE) {
    if ($content = $zip->getFromName('xl/sharedStrings.xml')) {
        $pos = stripos($content, 'Volume III');
        if ($pos !== false) {
            echo "Found 'Volume III' at position $pos\n";
            echo "Context: " . substr($content, $pos - 100, 500) . "\n";
        } else {
            echo "Volume III not found in shared strings\n";
        }

        $pos2 = stripos($content, 'Volume II');
        if ($pos2 !== false) {
            echo "Found 'Volume II' at position $pos2\n";
            echo "Context: " . substr($content, $pos2 - 100, 500) . "\n";
        }
    }
    $zip->close();
}
