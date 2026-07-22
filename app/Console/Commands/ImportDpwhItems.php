<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportDpwhItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dpwh:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import DPWH pay items from Excel';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = public_path('DPWH-Item#.xlsx');
        if (!file_exists($filePath)) {
            $this->error("File not found at: $filePath");
            return 1;
        }

        $this->info("Opening Excel file...");
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== TRUE) {
            $this->error("Failed to open XLSX as zip.");
            return 1;
        }

        $this->info("Loading shared strings...");
        $sstContent = $zip->getFromName('xl/sharedStrings.xml');
        if (!$sstContent) {
            $this->error("sharedStrings.xml not found.");
            return 1;
        }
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

        $this->info("Preparing database for import...");
        $count = 0;
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \App\Models\DpwhItem::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $currentVolume = "";
        $currentDivision = "";
        $currentPart = "";
        $currentSubPart = "";
        // Loop through worksheets
        $sheetIndex = 1;
        while ($sheetContent = $zip->getFromName("xl/worksheets/sheet{$sheetIndex}.xml")) {
            $this->info("Parsing xl/worksheets/sheet{$sheetIndex}.xml...");
            $sheetXml = simplexml_load_string($sheetContent);
            $rows = $sheetXml->sheetData->row;

            $currentVolume = "";
            $currentDivision = "";
            $currentPart = "";
            $currentSubPart = "";
            $currentItemNo = "";
            $currentItemTitle = "";

            $lastCreatedItemId = null; // Track item explicitly during parse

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
                if (empty($line))
                    continue;

                // Volume Detection
                if (preg_match('/Volume\s+(III|II)/i', $line, $m)) {
                    $currentVolume = strtoupper($m[1]);
                    $currentDivision = "";
                    $currentPart = "";
                    $currentSubPart = "";
                    $currentItemNo = "";
                    $currentItemTitle = "";
                    continue;
                }

                // Division Detection
                if (preg_match('/DIVISION\s+([IVXLC]+)\s*[–-]\s*(.*)/iu', $line, $m)) {
                    $currentDivision = trim("DIVISION " . $m[1] . " - " . $m[2], " |");
                    $currentPart = "";
                    $currentSubPart = "";
                    $currentItemNo = "";
                    $currentItemTitle = "";
                    continue;
                }

                // Part Detection
                if (preg_match('/PART\s+([A-Z]+)\s*[–-]\s*(.*)/iu', $line, $m)) {
                    $currentPart = trim("PART " . $m[1] . " - " . $m[2], " |");
                    $currentSubPart = "";
                    $currentItemNo = "";
                    $currentItemTitle = "";
                    continue;
                }

                // Item Detection (Standard "ITEM 800 - Title")
                if (preg_match('/ITEM\s+([A-Z0-9.\(\)]+)\s*[–-]\s*(.*)/iu', $line, $m)) {
                    $currentItemNo = trim($m[1]);
                    $currentItemTitle = trim($m[2]);
                    continue;
                }

                // Item Detection (Volume II Part A "A.1.1 Title", strictly no pipe characters)
                if (preg_match('/^([A-Z]\.[0-9]+(\.[0-9]+)?)\s+([^|]+)$/iu', $line, $m)) {
                    $currentItemNo = trim($m[1]);
                    $currentItemTitle = trim($m[3]);
                    continue;
                }

                // Pay Item Detection
                if (stripos($line, "Pay Item") !== false)
                    continue;

                if ($currentVolume && !empty($rowData[0])) {
                    $payItemNo = $rowData[0];
                    if (preg_match('/^[A-Z0-9.\(\)\s]+$/', $payItemNo)) {
                        $description = $rowData[2] ?? "";
                        $unit = $rowData[6] ?? "";

                        $newItem = \App\Models\DpwhItem::create([
                            'volume' => $currentVolume,
                            'division' => $currentDivision,
                            'part' => $currentPart,
                            'sub_part' => $currentSubPart,
                            'item_no' => $currentItemNo,
                            'item_title' => $currentItemTitle,
                            'pay_item_no' => $payItemNo,
                            'description' => $description,
                            'unit' => $unit,
                            'raw_data' => $rowData
                        ]);
                        $lastCreatedItemId = $newItem->id;
                        $count++;
                    }
                }

                // Remark detection (lines starting with *)
                if (strpos($line, "*") === 0) {
                    if ($lastCreatedItemId) {
                        \App\Models\DpwhItem::where('id', $lastCreatedItemId)->update(['remarks' => $line]);
                    }
                }
            }
            $sheetIndex++;
        }
        $zip->close();

        $this->info("Successfully imported $count items.");
        return 0;
    }
}
