<?php

$filePath = __DIR__ . '/public/DPWH-Item#.xlsx';
$zip = new ZipArchive();
if ($zip->open($filePath) === TRUE) {
    $sstContent = $zip->getFromName('xl/sharedStrings.xml');
    $sheetContent = $zip->getFromName('xl/worksheets/sheet1.xml');
    $zip->close();

    $sstXml = simplexml_load_string($sstContent);
    $sst = [];
    foreach ($sstXml->si as $si) {
        $t = "";
        if ($si->t) {
            $t = (string) $si->t;
        } else {
            foreach ($si->r as $r) {
                $t .= (string) $r->t;
            }
        }
        $sst[] = $t;
    }

    $sheetXml = simplexml_load_string($sheetContent);
    $rows = $sheetXml->sheetData->row;

    $count = 0;
    foreach ($rows as $row) {
        $rowData = [];
        foreach ($row->c as $c) {
            $t = (string) $c['t'];
            $v = (string) $c->v;
            if ($t === 's') {
                $rowData[] = $sst[(int) $v] ?? "";
            } else {
                $rowData[] = $v;
            }
        }
        $line = implode(" | ", $rowData);
        if (strpos($line, "*") !== false) {
            echo "Row " . $row['r'] . ": $line\n";
            $count++;
            if ($count > 20)
                break;
        }
    }
}
