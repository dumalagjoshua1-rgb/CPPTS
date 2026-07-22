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

    $data = [];
    $currentVolume = "";
    $currentDivision = "";
    $currentPart = "";
    $currentSubPart = "";
    $currentItem = "";
    $currentItemTitle = "";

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

        $line = implode(" | ", $rowData);
        if (empty($line))
            continue;

        // Volume Detection
        if (preg_match('/Volume\s+(II|III)/i', $line, $m)) {
            $currentVolume = strtoupper($m[1]);
            $currentDivision = "";
            $currentPart = "";
            $currentSubPart = "";
            $currentItem = "";
            continue;
        }

        // Division Detection
        if (preg_match('/DIVISION\s+([IVXLC]+)\s*-\s*(.*)/i', $line, $m)) {
            $currentDivision = "DIVISION " . $m[1] . " - " . $m[2];
            $currentPart = "";
            $currentSubPart = "";
            $currentItem = "";
            continue;
        }

        // Part Detection
        if (preg_match('/PART\s+([A-Z]+)\s*-\s*(.*)/i', $line, $m)) {
            $currentPart = "PART " . $m[1] . " - " . $m[2];
            $currentSubPart = "";
            $currentItem = "";
            continue;
        }

        // Item Detection
        if (preg_match('/ITEM\s+([A-Z0-9.\(\)]+)\s*[–-]\s*(.*)/iu', $line, $m)) {
            $currentItem = trim($m[1]);
            $currentItemTitle = trim($m[2]);
            continue;
        }

        // Pay Item Detection (usually starts with something like "100 (1)" or "B.1")
        // Rows with "Pay Item" header skip
        if (stripos($line, "Pay Item") !== false)
            continue;

        if ($currentVolume && !empty($rowData[0])) {
            $payItemNo = $rowData[0];
            // If it looks like a pay item number (has parentheses or matches item start)
            if (preg_match('/^[A-Z0-9.\(\)\s]+$/', $payItemNo)) {
                $description = $rowData[2] ?? "";
                $unit = $rowData[6] ?? "";

                // Remarks handling - look for lines starting with *
                // (Wait, remarks might be separate rows)

                $data[] = [
                    'volume' => $currentVolume,
                    'division' => $currentDivision,
                    'part' => $currentPart,
                    'sub_part' => $currentSubPart,
                    'item_number' => $currentItem,
                    'item_title' => $currentItemTitle,
                    'pay_item_number' => $payItemNo,
                    'description' => $description,
                    'unit' => $unit
                ];
            }
        }

        // Remark detection (lines starting with *)
        if (strpos($line, "*") === 0) {
            // Add remark to the LAST item added
            if (!empty($data)) {
                $data[count($data) - 1]['remarks'] = $line;
            }
        }
    }

    file_put_contents('dpwh_items.json', json_encode($data, JSON_PRETTY_PRINT));
    echo "Extracted " . count($data) . " items to dpwh_items.json\n";
}
