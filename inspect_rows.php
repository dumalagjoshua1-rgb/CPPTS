<?php
$zip = new ZipArchive();
if ($zip->open('public/DPWH-Item#.xlsx') === TRUE) {
    $sstContent = $zip->getFromName('xl/sharedStrings.xml');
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
        $sst[] = trim($t);
    }

    $found = false;
    for ($sheetIndex = 1; $sheetIndex <= 2; $sheetIndex++) {
        $sheetContent = $zip->getFromName("xl/worksheets/sheet{$sheetIndex}.xml");
        $sheetXml = simplexml_load_string($sheetContent);
        $rows = $sheetXml->sheetData->row;

        $prevLine = "";
        foreach ($rows as $row) {
            $rowData = [];
            foreach ($row->c as $c) {
                $t = (string) $c['t'];
                $v = (string) $c->v;
                if ($t === 's') {
                    $rowData[] = trim($sst[(int) $v] ?? "");
                } else {
                    $rowData[] = trim($v);
                }
            }
            $line = implode(" | ", array_filter($rowData));
            if (stripos($line, 'asphalt pavement placed') !== false) {
                echo "SHEET {$sheetIndex} -> PREVIOUS LINE: " . $prevLine . "\n";
                echo "STRAY LINE: " . $line . "\n";
                $found = true;
                break;
            }
            $prevLine = $line;
        }
        if ($found)
            break;
    }
}
