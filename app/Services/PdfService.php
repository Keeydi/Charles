<?php

namespace App\Services;

use App\Helpers\SettingsHelper;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PdfService
{
    public function generateBookingReceipt(Booking $booking): \Barryvdh\DomPDF\PDF
    {
        $churchInfo = SettingsHelper::getChurchInfo();

        $pdf = Pdf::loadView('pdf.admin-booking-invoice', [
            'booking' => $booking->load(['parishioner']),
            'churchInfo' => $churchInfo,
        ]);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Set additional options with UTF-8 encoding
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'isHtml5ParserEnabled' => true,
            'defaultMediaType' => 'screen',
            'isFontSubsettingEnabled' => true,
            'isPhpEnabled' => true,
            'enable_html5_parser' => true,
        ]);

        return $pdf;
    }

    public function generatePaymentReceipt(Booking $booking): \Barryvdh\DomPDF\PDF
    {
        if ($booking->payment_status !== 'paid_on_site') {
            throw new \Exception('Cannot generate payment receipt for unpaid booking');
        }

        $churchInfo = SettingsHelper::getChurchInfo();

        $pdf = Pdf::loadView('pdf.admin-payment-invoice', [
            'booking' => $booking->load(['parishioner']),
            'churchInfo' => $churchInfo,
        ]);

        $pdf->setPaper('A4', 'portrait');

        // Set additional options with UTF-8 encoding
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'isHtml5ParserEnabled' => true,
            'defaultMediaType' => 'screen',
            'isFontSubsettingEnabled' => true,
            'isPhpEnabled' => true,
            'enable_html5_parser' => true,
        ]);

        return $pdf;
    }

    public function generateInventoryReport(): \Barryvdh\DomPDF\PDF
    {
        $inventory = \App\Models\Inventory::where('archived_at', null)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $churchInfo = SettingsHelper::getChurchInfo();

        $pdf = Pdf::loadView('pdf.inventory-report', [
            'inventory' => $inventory,
            'churchInfo' => $churchInfo,
            'generated_at' => now(),
        ]);

        $pdf->setPaper('A4', 'portrait');

        // Set additional options with UTF-8 encoding
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'isHtml5ParserEnabled' => true,
            'defaultMediaType' => 'screen',
            'isFontSubsettingEnabled' => true,
            'isPhpEnabled' => true,
            'enable_html5_parser' => true,
        ]);

        return $pdf;
    }

    public function downloadBookingReceipt(Booking $booking): StreamedResponse
    {
        $pdf = $this->generateBookingReceipt($booking);
        $filename = "booking-receipt-{$booking->id}-".now()->format('Y-m-d').'.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function generateMonthlyBookingsReport(int $year, int $month): \Barryvdh\DomPDF\PDF
    {
        $startOfMonth = now()->setDate($year, $month, 1)->startOfMonth();
        $endOfMonth = (clone $startOfMonth)->endOfMonth();

        $bookings = Booking::with(['parishioner', 'sacramentConfig'])
            ->whereBetween('requested_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->orderBy('requested_date')
            ->orderBy('time_slot')
            ->get();

        $churchInfo = SettingsHelper::getChurchInfo();

        $pdf = Pdf::loadView('pdf.monthly-bookings-report', [
            'bookings' => $bookings,
            'churchInfo' => $churchInfo,
            'startOfMonth' => $startOfMonth,
            'endOfMonth' => $endOfMonth,
            'generatedAt' => now(),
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

        return $pdf;
    }

    public function downloadMonthlyBookingsReport(int $year, int $month): \Symfony\Component\HttpFoundation\Response
    {
        $pdf = $this->generateMonthlyBookingsReport($year, $month);
        $filename = 'monthly-bookings-' . $year . '-' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($filename);
    }

    public function streamBookingReceipt(Booking $booking): Response
    {
        $pdf = $this->generateBookingReceipt($booking);
        $filename = "booking-receipt-{$booking->id}.pdf";

        return $pdf->stream($filename);
    }

    public function downloadPaymentReceipt(Booking $booking): StreamedResponse
    {
        $pdf = $this->generatePaymentReceipt($booking);
        $filename = "payment-receipt-{$booking->id}-".now()->format('Y-m-d').'.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function downloadInventoryReport(): Response
    {
        $pdf = $this->generateInventoryReport();
        $filename = 'inventory-report-'.now()->format('Y-m-d').'.pdf';

        return $pdf->download($filename);
    }
}
