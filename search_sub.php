<?php

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
$zip = new ZipArchive();
if ($zip->open($filePath) === TRUE) {
    $sstContent = $zip->getFromName('xl/sharedStrings.xml');
    $zip->close();

    preg_match_all('/<si><t[^>]*>(Sub.*?)<\/t><\/si>/i', $sstContent, $matches);
    print_r(array_unique($matches[1]));
}
