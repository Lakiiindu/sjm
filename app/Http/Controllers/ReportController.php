<?php

namespace App\Http\Controllers;

use App\Services\PdfService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    protected ReportService $reportService;
    protected PdfService $pdfService;

    public function __construct(ReportService $reportService, PdfService $pdfService)
    {
        $this->reportService = $reportService;
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        return view('admin.reports.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'type' => 'required|in:inventory,sales,valuation,users,security',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $type = $request->input('type');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = match ($type) {
            'inventory' => $this->reportService->generateInventoryReport($startDate, $endDate),
            'sales' => $this->reportService->generateSalesReport($startDate, $endDate),
            'valuation' => $this->reportService->generateValuationReport($startDate, $endDate),
            'users' => $this->reportService->generateUserActivityReport($startDate, $endDate),
            'security' => $this->reportService->generateSecurityReport($startDate, $endDate),
        };

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'type' => 'required|in:inventory,sales,valuation,users,security',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $type = $request->input('type');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = match ($type) {
            'inventory' => $this->reportService->generateInventoryReport($startDate, $endDate),
            'sales' => $this->reportService->generateSalesReport($startDate, $endDate),
            'valuation' => $this->reportService->generateValuationReport($startDate, $endDate),
            'users' => $this->reportService->generateUserActivityReport($startDate, $endDate),
            'security' => $this->reportService->generateSecurityReport($startDate, $endDate),
        };

        $title = ucfirst($type) . ' Report';
        $filepath = $this->pdfService->generateReportPdf($title, $data, $type);

        return Response::download($filepath)->deleteFileAfterSend(true);
    }

    public function exportCsv(Request $request)
    {
        $request->validate([
            'type' => 'required|in:inventory,sales,valuation,users,security',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $type = $request->input('type');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = match ($type) {
            'inventory' => $this->reportService->generateInventoryReport($startDate, $endDate),
            'sales' => $this->reportService->generateSalesReport($startDate, $endDate),
            'valuation' => $this->reportService->generateValuationReport($startDate, $endDate),
            'users' => $this->reportService->generateUserActivityReport($startDate, $endDate),
            'security' => $this->reportService->generateSecurityReport($startDate, $endDate),
        };

        $headers = array_keys($data);
        $rows = [array_values($data)];

        $filepath = $this->reportService->exportToCsv($rows, $headers);

        return Response::download($filepath)->deleteFileAfterSend(true);
    }
}
