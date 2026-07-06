<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService)
    {
    }

    public function salesPdf(Request $request): Response
    {
        $data = $this->reportService->salesBetween(
            $request->query('from'),
            $request->query('to'),
        );

        return Pdf::loadView('reports.sales', $data)->download('sales-report.pdf');
    }
}
