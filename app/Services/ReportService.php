<?php

namespace App\Services;

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function generateInventoryReport(string $startDate, string $endDate): array
    {
        return [
            'total_items' => 0,
            'total_value' => 0,
            'items_by_category' => [],
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    public function generateSalesReport(string $startDate, string $endDate): array
    {
        return [
            'total_sales' => 0,
            'revenue' => 0,
            'transactions' => [],
            'sales_by_day' => [],
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    public function generateValuationReport(string $startDate, string $endDate): array
    {
        return [
            'total_valuation' => 0,
            'items_count' => 0,
            'by_category' => [],
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    public function generateUserActivityReport(string $startDate, string $endDate): array
    {
        $activeUsers = User::whereBetween('created_at', [$startDate, $endDate])->count();

        $activities = SystemLog::whereBetween('created_at', [$startDate, $endDate])
            ->select('module', DB::raw('count(*) as count'))
            ->groupBy('module')
            ->get();

        return [
            'active_users' => $activeUsers,
            'total_actions' => $activities->sum('count'),
            'by_module' => $activities->toArray(),
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    public function generateSecurityReport(string $startDate, string $endDate): array
    {
        $securityLogs = SystemLog::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('module', ['authentication', 'authorization', 'security'])
            ->get();

        $failedLogins = $securityLogs->where('action', 'login_failed')->count();
        $successfulLogins = $securityLogs->where('action', 'login_success')->count();

        return [
            'failed_logins' => $failedLogins,
            'successful_logins' => $successfulLogins,
            'security_events' => $securityLogs->count(),
            'critical_events' => $securityLogs->where('level', 'critical')->count(),
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    public function exportToCsv(array $data, array $headers): string
    {
        $filename = 'report_' . date('Y-m-d_His') . '.csv';
        $filepath = storage_path('app/reports/' . $filename);

        if (!is_dir(storage_path('app/reports'))) {
            mkdir(storage_path('app/reports'), 0755, true);
        }

        $file = fopen($filepath, 'w');
        fputcsv($file, $headers);

        foreach ($data as $row) {
            fputcsv($file, $row);
        }

        fclose($file);

        return $filepath;
    }
}
