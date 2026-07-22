<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SUS Questionnaire - Engineers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .page {
            page-break-after: always;
            padding: 40px;
        }
        .page:last-child {
            page-break-after: auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 22px;
            margin: 0 0 10px 0;
            color: #2c3e50;
        }
        .header p {
            font-size: 14px;
            color: #555;
            margin: 0;
        }
        .respondent-info {
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 15px;
        }
        .respondent-info table {
            width: 100%;
        }
        .respondent-info td {
            width: 50%;
            padding: 5px 0;
        }
        .instructions {
            margin-bottom: 25px;
            font-style: italic;
            font-size: 14px;
            background: #f9f9f9;
            padding: 10px;
            border-left: 4px solid #3498db;
        }
        table.sus-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table.sus-table th, table.sus-table td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }
        table.sus-table th {
            background-color: #f4f6f7;
            font-size: 12px;
            font-weight: bold;
        }
        table.sus-table td.question {
            text-align: left;
            width: 50%;
            font-size: 13px;
        }
        .circle {
            display: inline-block;
            width: 15px;
            height: 15px;
            border: 1px solid #777;
            border-radius: 50%;
        }
        .footer {
            margin-top: 40px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .footer textarea {
            width: 100%;
            height: 80px;
            border: 1px dashed #aaa;
            background: transparent;
        }
    </style>
</head>
<body>
';

$questions = [
    "1. I think that I would like to use this system frequently.",
    "2. I found the system unnecessarily complex.",
    "3. I thought the system was easy to use.",
    "4. I think that I would need the support of a technical person to be able to use this system.",
    "5. I found the various functions in this system were well integrated.",
    "6. I thought there was too much inconsistency in this system.",
    "7. I would imagine that most people would learn to use this system very quickly.",
    "8. I found the system very cumbersome to use.",
    "9. I felt very confident using the system.",
    "10. I needed to learn a lot of things before I could get going with this system."
];

for ($i = 1; $i <= 3; $i++) {
    $html .= '
    <div class="page">
        <div class="header">
            <h1>System Usability Scale (SUS)</h1>
            <p>Respondent Group: <strong>Engineers</strong> &nbsp; | &nbsp; Web-Based Construction Project Progress Tracking System</p>
        </div>

        <div class="respondent-info">
            <table>
                <tr>
                    <td><strong>Name / Initials:</strong> _______________________</td>
                    <td><strong>Date:</strong> ______________________</td>
                </tr>
                <tr>
                    <td><strong>Role/Position:</strong> Engineer / Evaluator</td>
                    <td><strong>Years of Experience:</strong> _______</td>
                </tr>
            </table>
        </div>

        <div class="instructions">
            Instructions: For each of the following statements, mark one box that best describes your reactions to the system today.
        </div>

        <table class="sus-table">
            <thead>
                <tr>
                    <th class="question">Statement</th>
                    <th>Strongly<br>Disagree<br>(1)</th>
                    <th><br>Disagree<br>(2)</th>
                    <th><br>Neutral<br>(3)</th>
                    <th><br>Agree<br>(4)</th>
                    <th>Strongly<br>Agree<br>(5)</th>
                </tr>
            </thead>
            <tbody>';
            
    foreach ($questions as $q) {
        $html .= '
                <tr>
                    <td class="question">' . htmlspecialchars($q) . '</td>
                    <td><div class="circle"></div></td>
                    <td><div class="circle"></div></td>
                    <td><div class="circle"></div></td>
                    <td><div class="circle"></div></td>
                    <td><div class="circle"></div></td>
                </tr>';
    }

    $html .= '
            </tbody>
        </table>

        <div class="footer">
            <p><strong>Additional Feedback or Comments (Optional):</strong></p>
            <div style="border: 1px dashed #aaa; height: 100px; width: 100%;"></div>
        </div>
    </div>';
}

$html .= '
</body>
</html>';

$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
$pdf->setPaper('A4', 'portrait');

// Save the PDF
$pdf->save(public_path('sus_questionnaire_engineers.pdf'));
echo "PDF successfully generated!\n";
