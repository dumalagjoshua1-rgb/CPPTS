<!DOCTYPE html>
<html>

<head>
    <title>Activities Budget Report - {{ $project->name }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f4f4f4;
            text-transform: uppercase;
            font-size: 10px;
            color: #555;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .positive {
            color: #2ecc71;
        }

        .negative {
            color: #e74c3c;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        h1 {
            font-size: 20px;
            margin: 0;
            text-transform: uppercase;
        }

        h2 {
            font-size: 14px;
            margin: 5px 0 0;
            color: #666;
        }

        .summary-box {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
        }

        .summary-item {
            text-align: center;
            flex: 1;
        }

        .summary-item label {
            display: block;
            font-size: 10px;
            text-transform: uppercase;
            color: #888;
        }

        .summary-item .value {
            font-size: 16px;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }

            @page {
                size: portrait;
                margin: 1cm;
            }
        }

        .btn {
            padding: 8px 15px;
            background: #0056A3;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="no-print"
        style="margin-bottom: 20px; padding: 20px; background: #eee; border-bottom: 1px solid #ddd; text-align: center;">
        <button class="btn" onclick="window.print()">Print Report</button>
        <button class="btn" onclick="window.close()" style="background: #666; margin-left: 10px;">Close</button>
    </div>

    <div class="header">
        <h1>{{ $project->name }}</h1>
        <h2>Activities Budget & Cost Report</h2>
        <p style="margin: 5px 0 0; font-size: 11px; color: #888;">Generated on {{ now()->format('F j, Y h:i A') }}</p>
    </div>

    @php
        $totalProjectBudget = $project->budget;
        $totalAllocated = $tasks->sum('amount');
        $totalActual = $tasks->sum('cumulative_actual_amount');
        $projectBalance = $totalProjectBudget - $totalActual;
        $efficiency = $totalProjectBudget > 0 ? ($totalActual / $totalProjectBudget) * 100 : 0;
    @endphp

    <div class="summary-box">
        <div class="summary-item">
            <label>Total Project Budget</label>
            <div class="value">₱{{ number_format($totalProjectBudget, 2) }}</div>
        </div>
        <div class="summary-item">
            <label>Allocated to Activities</label>
            <div class="value">₱{{ number_format($totalAllocated, 2) }}</div>
        </div>
        <div class="summary-item">
            <label>Total Actual Cost</label>
            <div class="value">₱{{ number_format($totalActual, 2) }}</div>
        </div>
        <div class="summary-item">
            <label>Project Balance</label>
            <div class="value {{ $projectBalance >= 0 ? 'positive' : 'negative' }}">
                ₱{{ number_format($projectBalance, 2) }}
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 80px;">Item No</th>
                <th>Activity Description</th>
                <th class="text-right" style="width: 120px;">Budgeted Amount</th>
                <th class="text-right" style="width: 120px;">Actual Amount</th>
                <th class="text-right" style="width: 120px;">Variance</th>
                <th class="text-center" style="width: 100px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                @php
                    $budgeted = $task->amount;
                    $actual = $task->cumulative_actual_amount;
                    $variance = $budgeted - $actual;
                    $status = $variance >= 0 ? 'ON TARGET' : 'OVER BUDGET';
                    if ($budgeted > 0 && $variance < ($budgeted * 0.1) && $variance >= 0) {
                        $status = 'NEAR LIMIT';
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $task->item_no }}</td>
                    <td>{{ $task->title ?: $task->description }}</td>
                    <td class="text-right">₱{{ number_format($budgeted, 2) }}</td>
                    <td class="text-right">₱{{ number_format($actual, 2) }}</td>
                    <td class="text-right {{ $variance >= 0 ? 'positive' : 'negative' }}">
                        ₱{{ number_format($variance, 2) }}
                    </td>
                    <td class="text-center" style="font-weight: bold; font-size: 9px;">
                        {{ $status }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #f4f4f4; font-weight: bold;">
                <td colspan="2" class="text-right">TOTALS</td>
                <td class="text-right">₱{{ number_format($totalBudget, 2) }}</td>
                <td class="text-right">₱{{ number_format($totalActual, 2) }}</td>
                <td class="text-right {{ $overallVariance >= 0 ? 'positive' : 'negative' }}">
                    ₱{{ number_format($overallVariance, 2) }}
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px; display: flex; justify-content: space-between;">
        <div style="width: 200px;">
            <p style="margin-bottom: 40px;">Prepared By:</p>
            <div style="border-top: 1px solid #000; text-align: center; padding-top: 5px;">
                {{ Auth::user()->name }}
            </div>
        </div>
        <div style="width: 200px;">
            <p style="margin-bottom: 40px;">Approved By:</p>
            <div style="border-top: 1px solid #000; text-align: center; padding-top: 5px;">
                Project Manager / Owner
            </div>
        </div>
    </div>
</body>

</html>