<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReceiptController extends Controller
{
    public function downloadReceipt($bookingId): StreamedResponse
    {
        $booking = Booking::where('id', $bookingId)
            ->where('parishioner_id', Auth::guard('parishioner')->id())
            ->with(['parishioner', 'sacramentConfig'])
            ->firstOrFail();

        // Generate PDF with proper UTF-8 encoding
        $pdf = Pdf::loadView('pdf.parishioner-invoice', [
            'booking' => $booking,
            'parishioner' => $booking->parishioner,
        ]);

        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'isHtml5ParserEnabled' => true,
            'defaultMediaType' => 'screen',
            'isFontSubsettingEnabled' => true,
            'isPhpEnabled' => true,
            'enable_html5_parser' => true,
        ]);

        $filename = 'booking-receipt-'.$booking->id.'-'.date('Y-m-d').'.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
