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
        if ($si->t) {
            $sst[] = (string) $si->t;
        } else {
            $t = "";
            foreach ($si->r as $r) {
                $t .= (string) $r->t;
            }
            $sst[] = $t;
        }
    }

    echo "Corrected Shared Strings Count: " . count($sst) . "\n";

    $sheetXml = simplexml_load_string($sheetContent);
    $rows = $sheetXml->sheetData->row;
    echo "Total Rows found via SimpleXML: " . count($rows) . "\n";

    $volume2Start = -1;
    $volume3Start = -1;

    foreach ($rows as $row) {
        $rowIdx = (int) $row['r'];
        $rowData = [];
        foreach ($row->c as $c) {
            $t = (string) $c['t'];
            $v = (string) $c->v;
            if ($t === 's') {
                $rowData[] = $sst[(int) $v] ?? "[$v]";
            } else {
                $rowData[] = $v;
            }
        }
        $line = implode(" | ", $rowData);
        if (stripos($line, "Volume II") !== false && $volume2Start === -1) {
            $volume2Start = $rowIdx;
            echo "Volume II found at row $rowIdx\n";
        }
        if (stripos($line, "Volume III") !== false && $volume3Start === -1) {
            $volume3Start = $rowIdx;
            echo "Volume III found at row $rowIdx\n";
        }

        if ($rowIdx < 20 || ($rowIdx > $volume2Start && $rowIdx < $volume2Start + 20) || ($rowIdx > $volume3Start && $rowIdx < $volume3Start + 20)) {
            // echo "Row $rowIdx: $line\n";
        }
    }

    if ($volume2Start === -1)
        echo "Volume II NOT found in rows\n";
    if ($volume3Start === -1)
        echo "Volume III NOT found in rows\n";
}
