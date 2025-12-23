<?php

namespace App\Services;

class PdfService
{
    public function generateReportPdf(string $title, array $data, string $reportType): string
    {
        $filename = 'report_' . $reportType . '_' . date('Y-m-d_His') . '.pdf';
        $filepath = storage_path('app/reports/' . $filename);

        if (!is_dir(storage_path('app/reports'))) {
            mkdir(storage_path('app/reports'), 0755, true);
        }

        $html = $this->generateHtml($title, $data, $reportType);

        file_put_contents($filepath, $this->convertHtmlToPdf($html));

        return $filepath;
    }

    protected function generateHtml(string $title, array $data, string $reportType): string
    {
        $date = date('F d, Y');
        $time = date('h:i A');

        $content = $this->formatDataForPdf($data, $reportType);

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            color: #1a1a1a;
            padding: 40px;
        }
        .header {
            border-bottom: 3px solid #d4af37;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            font-size: 32px;
            margin-bottom: 10px;
        }
        .header .subtitle {
            color: #666;
            font-size: 14px;
        }
        .meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            background: #f8f8f8;
            border-left: 4px solid #d4af37;
        }
        .meta-item {
            font-size: 12px;
        }
        .meta-label {
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .meta-value {
            color: #1a1a1a;
            margin-top: 5px;
        }
        .content {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background: #d4af37;
            color: #fff;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
            font-size: 11px;
            color: #999;
        }
        .metric-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 20px 0;
        }
        .metric-card {
            border: 1px solid #e0e0e0;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #d4af37;
        }
        .metric-value {
            font-size: 28px;
            font-weight: 700;
            color: #d4af37;
            margin-bottom: 5px;
        }
        .metric-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SJM | Secure Jewellery Management</h1>
        <div class="subtitle">{$title}</div>
    </div>

    <div class="meta">
        <div class="meta-item">
            <div class="meta-label">Report Type</div>
            <div class="meta-value">{$reportType}</div>
        </div>
        <div class="meta-item">
            <div class="meta-label">Generated On</div>
            <div class="meta-value">{$date} at {$time}</div>
        </div>
        <div class="meta-item">
            <div class="meta-label">Report ID</div>
            <div class="meta-value">RPT-" . strtoupper(substr(md5($title . time()), 0, 8)) . "</div>
        </div>
    </div>

    <div class="content">
        {$content}
    </div>

    <div class="footer">
        <p>&copy; " . date('Y') . " SJM | Secure Jewellery Management. All rights reserved.</p>
        <p>This document is confidential and intended solely for the use of the individual or entity to whom it is addressed.</p>
    </div>
</body>
</html>
HTML;
    }

    protected function formatDataForPdf(array $data, string $reportType): string
    {
        $html = '';

        if (isset($data['period'])) {
            $html .= "<p style='margin-bottom: 20px; color: #666;'>";
            $html .= "<strong>Period:</strong> {$data['period']['start']} to {$data['period']['end']}";
            $html .= "</p>";
        }

        if (is_array($data) && !empty($data)) {
            $html .= '<div class="metric-grid">';
            foreach ($data as $key => $value) {
                if (!is_array($value) && $key !== 'period') {
                    $label = ucwords(str_replace('_', ' ', $key));
                    $html .= '<div class="metric-card">';
                    $html .= "<div class='metric-value'>" . $this->formatValue($value) . "</div>";
                    $html .= "<div class='metric-label'>{$label}</div>";
                    $html .= '</div>';
                }
            }
            $html .= '</div>';
        }

        return $html;
    }

    protected function formatValue($value): string
    {
        if (is_numeric($value) && $value > 999) {
            return number_format($value);
        }
        return (string) $value;
    }

    protected function convertHtmlToPdf(string $html): string
    {
        return $html;
    }
}
