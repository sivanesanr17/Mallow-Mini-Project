<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BookingReportService;
use App\Models\Bus;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Display filtered booking reports with pagination.
     */
    public function index(Request $request)
    {
        $buses = Bus::all();

        $bookings = $this->filteredBookings($request)
            ->latest()
            ->paginate(15);

        return view('reports.index', compact('buses', 'bookings'));
    }

    /**
     * Export filtered booking report as a PDF file.
     */
    public function exportPdf(Request $request, BookingReportService $service)
    {
        $bookings = $service->filter($request)->get();

        $pdf = Pdf::loadView('reports.pdf', compact('bookings'));

        return $pdf->download('bookings-report.pdf');
    }
}
