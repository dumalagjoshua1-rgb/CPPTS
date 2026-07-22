<?php

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
if (!file_exists($filePath)) {
    die("File not found at: $filePath\n");
}

$zip = new ZipArchive();
$res = $zip->open($filePath);
if ($res === TRUE) {
    echo "Successfully opened zip file.\n";
    echo "Number of files: " . $zip->numFiles . "\n";
    for ($i = 0; $i < min(20, $zip->numFiles); $i++) {
        echo "File: " . $zip->getNameIndex($i) . "\n";
    }
    $zip->close();
} else {
    echo "Failed to open zip file. Error code: $res\n";
    // Error codes: 
    // ZipArchive::ER_EXISTS (10)
    // ZipArchive::ER_INCONS (21)
    // ZipArchive::ER_INVAL (18)
    // ZipArchive::ER_MEMORY (14)
    // ZipArchive::ER_NOENT (9)
    // ZipArchive::ER_NOZIP (19)
    // ZipArchive::ER_OPEN (11)
    // ZipArchive::ER_READ (5)
    // ZipArchive::ER_SEEK (4)
}
