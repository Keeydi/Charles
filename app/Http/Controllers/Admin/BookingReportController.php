<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PdfService;
use Illuminate\Http\Request;

class BookingReportController extends Controller
{
    public function monthly(Request $request, PdfService $pdfService)
    {
        $year = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);

        return $pdfService->downloadMonthlyBookingsReport($year, $month);
    }
}


