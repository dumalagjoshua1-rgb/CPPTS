<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->title }} - {{ $frequency }} Monitoring Report</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0056A3;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            color: #0056A3;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

        .project-details {
            margin-bottom: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        .project-details td {
            padding: 5px;
        }

        .project-details strong {
            color: #0056A3;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table.data-table th {
            background-color: #0056A3;
            color: white;
            font-weight: bold;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .status-badge {
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }

        .status-complete {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-in_progress {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-todo {
            background-color: #f3f4f6;
            color: #374151;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .progress-bar-container {
            width: 100%;
            background-color: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            height: 10px;
            margin-top: 5px;
        }

        .progress-bar {
            background-color: #0056A3;
            height: 100%;
        }

        .critical-yes {
            color: #dc2626;
            font-weight: bold;
        }

        .amount {
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Monitoring Report: {{ $project->title }}</h1>
        <p>Frequency: <strong>{{ $frequency }}</strong> | Generated on: <strong>{{ $reportDate }}</strong></p>
    </div>

    <table class="project-details">
        <tr>
            <td><strong>Project Budget:</strong> ₱{{ number_format($project->budget, 2) }}</td>
            <td><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td><strong>Overall Progress:</strong> {{ $project->progress }}%</td>
            <td><strong>Target Date:</strong> {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}</td>
        </tr>
    </table>

    <div style="margin-bottom: 20px;">
        <h3 style="color: #0056A3; margin-bottom: 5px;">Project Completion</h3>
        <div class="progress-bar-container" style="height: 15px;">
            <div class="progress-bar"
                style="width: {{ $project->progress }}%; background-color: {{ $project->progress >= 100 ? '#16a34a' : '#FF8200' }};">
            </div>
        </div>
    </div>

    <h3 style="color: #0056A3; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Activity Status (CPM & Progress
        Snapshot)</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Activity Description</th>
                <th>Assigned To</th>
                <th>Status</th>
                <th>Critical</th>
                <th>Dates (Start - Due)</th>
                <th>Progress (%)</th>
                <th class="amount">Budget Allocation</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>
                        <strong>{{ $task->title }}</strong>
                        @if($task->description && $task->description !== $task->title)
                            <br><span style="font-size: 10px; color: #666;">{{ Str::limit($task->description, 50) }}</span>
                        @endif
                    </td>
                    <td>{{ $task->assignedUser->name ?? 'Unassigned' }}</td>
                    <td>
                        <span class="status-badge status-{{ $task->status }}">
                            {{ str_replace('_', ' ', $task->status) }}
                        </span>
                    </td>
                    <td class="{{ $task->is_sticky_critical ? 'critical-yes' : '' }}">
                        {{ $task->is_sticky_critical ? 'Yes' : 'No' }}
                    </td>
                    <td style="font-size: 11px;">
                        {{ $task->assigned_date ? \Carbon\Carbon::parse($task->assigned_date)->format('M d') : 'TBD' }}
                        -
                        {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d') : 'TBD' }}
                    </td>
                    <td>
                        {{ $task->progress }}%
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: {{ $task->progress }}%;"></div>
                        </div>
                    </td>
                    <td class="amount">₱{{ number_format($task->amount, 2) }}</td>
                </tr>
            @endforeach
            @if($tasks->isEmpty())
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">No activities available for this project.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Construction Project Progress Tracking System (CPPTS) &copy; {{ date('Y') }} | System Generated Document
    </div>

</body>

</html>