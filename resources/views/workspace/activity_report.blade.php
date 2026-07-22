<!DOCTYPE html>
<html>

<head>
    <title>Activity Progress Report - {{ $project->name }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f0f0f0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        h2 {
            font-size: 14px;
            margin-bottom: 20px;
            color: #666;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }

            @page {
                size: landscape;
            }
        }

        .btn {
            padding: 8px 15px;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="no-print"
        style="margin-bottom: 20px; padding: 20px; background: #f9f9f9; border-bottom: 1px solid #ddd;">
        <button class="btn" onclick="window.print()">&#x1F5A8; Print Report</button>
        <button class="btn" onclick="window.close()" style="background: #999; margin-left: 10px;">Close Window</button>
    </div>

    <div style="padding: 0 20px;">
        <h1>{{ $project->name }} - Activity Progress Report</h1>
        <h2>Generated on {{ now()->format('F j, Y h:i A') }}</h2>

        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 80px;">Item No</th>
                    <th rowspan="2">Description</th>
                    <th rowspan="2" style="width: 50px;">Unit</th>
                    <th rowspan="2" class="text-right" style="width: 80px;">Total Qty</th>
                    <th rowspan="2" class="text-right" style="width: 100px;">Total Amount</th>
                    <th rowspan="2" class="text-right" style="width: 60px;">% Wt</th>
                    <th colspan="3" class="text-center" style="background: #fff8e1;">Previous Period</th>
                    <th colspan="3" class="text-center" style="background: #e1f5fe;">This Period</th>
                    <th colspan="3" class="text-center" style="background: #e8f5e9;">To Date</th>
                </tr>
                <tr>
                    <!-- Previous -->
                    <th class="text-right" style="background: #fff8e1;">Qty</th>
                    <th class="text-right" style="background: #fff8e1;">Amount</th>
                    <th class="text-right" style="background: #fff8e1;">%</th>
                    <!-- This Period -->
                    <th class="text-right" style="background: #e1f5fe;">Qty</th>
                    <th class="text-right" style="background: #e1f5fe;">Amount</th>
                    <th class="text-right" style="background: #e1f5fe;">%</th>
                    <!-- To Date -->
                    <th class="text-right" style="background: #e8f5e9;">Qty</th>
                    <th class="text-right" style="background: #e8f5e9;">Amount</th>
                    <th class="text-right" style="background: #e8f5e9;">%</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalAmount = 0;
                    $totalPrevAmount = 0;
                    $totalPeriodAmount = 0;
                    $totalToDateAmount = 0;

                    $totalWeight = 0;
                    $totalPrevProgress = 0;
                    $totalPeriodProgress = 0;
                    $totalToDateProgress = 0;

                    $splCount = 0;
                    function toRoman($num)
                    {
                        $n = intval($num);
                        $result = '';
                        $lookup = [
                            'M' => 1000,
                            'CM' => 900,
                            'D' => 500,
                            'CD' => 400,
                            'C' => 100,
                            'XC' => 90,
                            'L' => 50,
                            'XL' => 40,
                            'X' => 10,
                            'IX' => 9,
                            'V' => 5,
                            'IV' => 4,
                            'I' => 1
                        ];
                        foreach ($lookup as $roman => $value) {
                            $matches = intval($n / $value);
                            $result .= str_repeat($roman, $matches);
                            $n = $n % $value;
                        }
                        return $result;
                    }
                @endphp
                @foreach($tasks as $task)
                    @php
                        $totalAmount += $task->amount;
                        $totalPrevAmount += $task->previous_amount;
                        $totalPeriodAmount += $task->this_period_amount;
                        $totalToDateAmount += $task->to_date_amount;

                        $totalWeight += $task->weight;
                        $totalPrevProgress += $task->previous_progress;
                        $totalPeriodProgress += $task->this_period_progress;
                        $totalToDateProgress += $task->to_date_progress;

                        $displayItemNo = $task->item_no;
                        if ($task->is_spl) {
                            $splCount++;
                            $displayItemNo = 'SPL ' . toRoman($splCount);
                        }
                    @endphp
                    <tr>
                        <td>{{ $displayItemNo }}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->unit }}</td>
                        <td class="text-right">{{ number_format($task->qty, 2) }}</td>
                        <td class="text-right">{{ number_format($task->amount, 2) }}</td>
                        <td class="text-right">{{ number_format($task->weight, 2) }}%</td>

                        <!-- Previous -->
                        <td class="text-right">{{ number_format($task->previous_qty, 2) }}</td>
                        <td class="text-right">{{ number_format($task->previous_amount, 2) }}</td>
                        <td class="text-right">{{ number_format($task->previous_progress, 2) }}%</td>

                        <!-- This Period -->
                        <td class="text-right">{{ number_format($task->this_period_qty, 2) }}</td>
                        <td class="text-right">{{ number_format($task->this_period_amount, 2) }}</td>
                        <td class="text-right">{{ number_format($task->this_period_progress, 2) }}%</td>

                        <!-- To Date -->
                        <td class="text-right">{{ number_format($task->to_date_qty, 2) }}</td>
                        <td class="text-right">{{ number_format($task->to_date_amount, 2) }}</td>
                        <td class="text-right" style="font-weight: bold;">{{ number_format($task->to_date_progress, 2) }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="font-weight: bold; background: #f0f0f0;">
                    <td colspan="4" class="text-right">TOTALS</td>
                    <td class="text-right">{{ number_format($totalAmount, 2) }}</td>
                    <td class="text-right">{{ number_format($totalWeight, 2) }}%</td>
                    <td></td>
                    <td class="text-right">{{ number_format($totalPrevAmount, 2) }}</td>
                    <td class="text-right">{{ number_format($totalPrevProgress, 2) }}%</td>
                    <td></td>
                    <td class="text-right">{{ number_format($totalPeriodAmount, 2) }}</td>
                    <td class="text-right">{{ number_format($totalPeriodProgress, 2) }}%</td>
                    <td></td>
                    <td class="text-right">{{ number_format($totalToDateAmount, 2) }}</td>
                    <td class="text-right">{{ number_format($totalToDateProgress, 2) }}%</td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 30px; display: flex; justify-content: space-between;">
            <div>
                <p><strong>Prepared By:</strong></p>
                <div style="margin-top: 40px; border-top: 1px solid #000; width: 200px; text-align: center;">
                    {{ Auth::user()->name }}
                </div>
            </div>
            <div>
                <p><strong>Approved By:</strong></p>
                <div style="margin-top: 40px; border-top: 1px solid #000; width: 200px;"></div>
            </div>
        </div>
    </div>
</body>

</html>