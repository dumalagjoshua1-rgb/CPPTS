<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $project->name }} - Performance Report</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            line-height: 1.5;
            font-size: 14px;
        }

        .header {
            border-bottom: 2px solid #0056A3;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #0056A3;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0 0;
            color: #555;
        }

        .grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 15px;
            margin-bottom: 20px;
        }

        .card {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 12px;
            text-transform: uppercase;
            color: #777;
        }

        .card .value {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background: #f5f5f5;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-green {
            color: #2ecc71;
        }

        .text-red {
            color: #e74c3c;
        }

        .section-title {
            font-size: 18px;
            color: #0056A3;
            margin-top: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Project Performance Report</h1>
        <p><strong>Project:</strong> {{ $project->name }}</p>
        <p>
            <strong>Report Range:</strong> {{ ucfirst($data['filters']['range']) }}
            @if($data['filters']['start_date']) (Since {{ $data['filters']['start_date'] }}) @endif
        </p>
        <p><strong>Generated on:</strong> {{ now()->format('F j, Y, h:i A') }}</p>
    </div>

    <table class="grid">
        <tr>
            <td class="card" width="50%" align="center">
                <h3>Schedule Variance</h3>
                <p class="value {{ $data['project_kpis']['schedule_variance'] >= 0 ? 'text-green' : 'text-red' }}">
                    {{ $data['project_kpis']['schedule_variance'] > 0 ? '+' : '' }}{{ $data['project_kpis']['schedule_variance'] }}%
                </p>
            </td>
            <td class="card" width="50%" align="center">
                <h3>Budget Variance</h3>
                <p class="value {{ $data['project_kpis']['budget_variance'] >= 0 ? 'text-green' : 'text-red' }}">
                    Php {{ number_format($data['project_kpis']['budget_variance'], 2) }}
                </p>
            </td>
        </tr>
    </table>

    <h2 class="section-title">Financial Breakdown</h2>
    <table class="table">
        <tr>
            <th>Total Project Budget</th>
            <td class="text-right">Php {{ number_format($data['project_kpis']['total_budget'], 2) }}</td>
        </tr>
        <tr>
            <th>Total Actual Expenditure</th>
            <td class="text-right">Php {{ number_format($data['project_kpis']['total_spent'], 2) }}</td>
        </tr>
        <tr>
            <th>Final Budget Variance</th>
            <td class="text-right"><strong>Php {{ number_format($data['project_kpis']['budget_variance'], 2) }}</strong>
            </td>
        </tr>
    </table>

    <h2 class="section-title">Task Distribution & Progress</h2>
    <table class="table">
        <tr>
            <th>Status</th>
            <th class="text-right">Task Count</th>
        </tr>
        <tr>
            <td>Completed</td>
            <td class="text-right">{{ $data['task_stats']['completed'] }}</td>
        </tr>
        <tr>
            <td>In Progress</td>
            <td class="text-right">{{ $data['task_stats']['in_progress'] }}</td>
        </tr>
        <tr>
            <td>For Review</td>
            <td class="text-right">{{ $data['task_stats']['review'] }}</td>
        </tr>
        <tr>
            <td>To Do</td>
            <td class="text-right">{{ $data['task_stats']['todo'] }}</td>
        </tr>
        <tr style="background:#f9f9f9; font-weight:bold;">
            <td>Total Active Tasks</td>
            <td class="text-right">{{ $data['task_stats']['total'] }}</td>
        </tr>
    </table>

    <h2 class="section-title">Risk Analysis</h2>
    <table class="table">
        <tr>
            <th width="70%">Risk Metric</th>
            <th class="text-right">Value</th>
        </tr>
        <tr>
            <td>Overdue Tasks</td>
            <td class="text-right {{ $data['risks']['overdue'] > 0 ? 'text-red' : '' }}">{{ $data['risks']['overdue'] }}
            </td>
        </tr>
        <tr>
            <td>Sticky Critical Tasks</td>
            <td class="text-right {{ $data['risks']['critical'] > 0 ? 'text-red' : '' }}">
                {{ $data['risks']['critical'] }}
            </td>
        </tr>
    </table>

    <div style="margin-top: 50px; text-align: center; font-size: 11px; color: #aaa;">
        <p>This document is automatically generated by the CPPTS System.</p>
    </div>

</body>

</html>