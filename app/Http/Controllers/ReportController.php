<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BookingReportService;
use App\Models\Bus;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(BookingReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display filtered booking reports with pagination.
     */
    public function index(Request $request)
    {
        $buses = Bus::all();

        // Use the service instead of undefined method
        $bookings = $this->reportService->filter($request)
            ->latest()
            ->paginate(15);

        return view('reports.index', compact('buses', 'bookings'));
    }

    /**
     * Export filtered booking report as a PDF file.
     */
    public function exportPdf(Request $request)
    {
        $bookings = $this->reportService->filter($request)->get();

        $pdf = Pdf::loadView('reports.pdf', compact('bookings'));

        return $pdf->download('bookings-report.pdf');
    }
}
