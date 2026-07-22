<?php

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
$zip = new ZipArchive();
if ($zip->open($filePath) === TRUE) {
    $sstContent = $zip->getFromName('xl/sharedStrings.xml');
    $zip->close();

    if (stripos($sstContent, 'Sub-part') !== false) {
        echo "Found 'Sub-part' in shared strings\n";
        // Find positions
        preg_match_all('/<si><t[^>]*>(.*?)<\/t><\/si>/s', $sstContent, $matches);
        foreach ($matches[1] as $index => $str) {
            if (stripos($str, 'Sub-part') !== false) {
                echo "[$index]: $str\n";
            }
        }
    } else {
        echo "'Sub-part' NOT found in shared strings\n";
    }
}
