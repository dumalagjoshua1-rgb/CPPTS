<?php
$zip = new ZipArchive;
if ($zip->open('public/ThesisProposal-PDV ver6.4.docx') === TRUE) {
    file_put_contents('extract.txt', strip_tags($zip->getFromName('word/document.xml')));
    $zip->close();
    echo "Done.\n";
} else {
    echo "Failed to open docx file.\n";
}
