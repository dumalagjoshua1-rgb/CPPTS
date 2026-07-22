<!DOCTYPE html>
<html>

<head>
    <title>PERT/CPM Chart - {{ $project->name }}</title>
    <script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background-color: #f4f7f6;
        }

        .header {
            margin-bottom: 30px;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 15px;
            color: #2c3e50;
        }

        .mermaid {
            margin-top: 20px;
            overflow: auto;
        }

        /* CPM Box Styling */
        .cpm-node {
            border-collapse: collapse;
            background: white;
            min-width: 140px;
            font-size: 13px;
            line-height: 1.2;
            color: #333;
        }

        .cpm-node th, .cpm-node td {
            border: 1px solid #333;
            padding: 4px;
            text-align: center;
        }

        .cpm-node .title-cell {
            background: #f8f9fa;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 4px;
        }

        .cpm-node .label-cell {
            font-size: 11px;
            background: #eee;
            width: 30px;
        }

        .cpm-node .val-cell {
            font-weight: 700;
            width: 40px;
        }

        .critical-node .cpm-node {
           border: 2px solid #e74c3c;
        }
        
        .critical-node .cpm-node .title-cell {
            background: #fdf2f2;
            color: #c0392b;
        }

        .legend {
            padding: 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 11px;
            max-width: 450px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }

        .color-box {
            width: 30px;
            height: 15px;
            margin-right: 12px;
            border: 1px solid #333;
        }

        .critical-line {
            background: #e74c3c;
            height: 3px !important;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
                background: white;
            }
            .legend {
                box-shadow: none;
                border: 1px solid #000;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #2c3e50; color: white; border: none; border-radius: 4px;">Print Chart</button>
            <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; margin-left:10px; background: #95a5a6; color: white; border: none; border-radius: 4px;">Close</button>
        </div>
        <div style="font-size: 0.9rem; color: #666;">
            * Critical Path highlighted in Red
        </div>
    </div>

    <div class="header" style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <h1 style="margin: 0;">{{ $project->name }}</h1>
            <h3 style="margin: 5px 0 0 0; opacity: 0.7;">Activity Network Diagram (PERT/CPM)</h3>
            <p style="margin: 10px 0 0 0; font-size: 0.85rem; color: #666;">Generated: {{ now()->format('M d, Y | h:i A') }}</p>
        </div>
        
        <div class="legend">
            <strong style="display: block; margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 3px; font-size: 12px;">Node Format & Legend:</strong>
            
            <div style="display: flex; gap: 20px; align-items: flex-start;">
                <!-- Format Explanation -->
                <table class="cpm-node" style="width: 160px; font-size: 10px;">
                    <tr><td colspan="3" class="title-cell" style="padding: 4px; font-size: 11px;">Activity Name</td></tr>
                    <tr>
                        <td rowspan="2" class="label-cell" style="width: 40px;">Dur</td>
                        <td class="label-cell">ES</td>
                        <td class="label-cell">EF</td>
                    </tr>
                    <tr>
                        <td class="label-cell">LS</td>
                        <td class="label-cell">LF</td>
                    </tr>
                    <tr>
                        <td class="label-cell">Slack</td>
                        <td colspan="2" class="val-cell">LS - ES</td>
                    </tr>
                </table>

                <div style="flex: 1;">
                    <div class="legend-item">
                        <div class="color-box" style="width: 20px; height: 10px; border: 2px solid #e74c3c; background: #fdf2f2;"></div>
                        <span><strong>Critical Path Activity</strong></span>
                    </div>
                    <div class="legend-item">
                        <div class="color-box" style="width: 20px; height: 3px; background: #e74c3c; border: none;"></div>
                        <span><strong>Critical Relationship</strong></span>
                    </div>
                    <div class="legend-item" style="margin-top: 8px; font-size: 10px; color: #666; display: block; line-height: 1.2;">
                        <div>ES: Early Start | EF: Early Finish</div>
                        <div>LS: Late Start &nbsp;| LF: Late Finish</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mermaid">
        graph LR
        @foreach($tasks as $task)
            T{{ $task->id }}["<table class='cpm-node'><tr><td colspan='3' class='title-cell'>{{ $task->item_no ?: '#' }} {{ $task->title ?: $task->description }}</td></tr><tr><td rowspan='2' class='val-cell' style='width:50px;'>{{ $task->duration }}<br/><small style='font-size:9px; font-weight:normal;'>Days</small></td><td class='val-cell'>{{ $task->es }}</td><td class='val-cell'>{{ $task->ef }}</td></tr><tr><td class='val-cell'>{{ $task->ls }}</td><td class='val-cell'>{{ $task->lf }}</td></tr><tr><td class='label-cell'>Slack</td><td colspan='2' class='val-cell'>{{ $task->slack }}</td></tr></table>"]
            @if($task->is_critical)
                class T{{ $task->id }} critical-node
            @endif
        @endforeach

        @php $linkIndex = 0; @endphp
        @foreach($tasks as $task)
            @foreach($task->predecessors as $pred)
                T{{ $pred->id }} --> T{{ $task->id }}
                @php
                    $predTask = $tasks->firstWhere('id', $pred->id);
                    $isLinkCritical = $task->is_critical && $predTask && $predTask->is_critical;
                @endphp
                @if($isLinkCritical)
                    linkStyle {{ $linkIndex }} stroke:#e74c3c,stroke-width:3px
                @endif
                @php $linkIndex++; @endphp
            @endforeach
        @endforeach
    </div>



    <script>
        mermaid.initialize({
            startOnLoad: true,
            theme: 'default',
            flowchart: {
                useMaxWidth: false,
                htmlLabels: true
            }
        });
    </script>
</body>

</html>