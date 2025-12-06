<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Booking Invoice - {{ $booking->sacrament_display_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
        }

        .church-name {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }

        .church-address {
            font-size: 10px;
            color: #666;
            margin-bottom: 10px;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin-top: 15px;
        }

        .receipt-info {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .receipt-info-row {
            display: table-row;
        }

        .receipt-info-cell {
            display: table-cell;
            padding: 5px;
            border-bottom: 1px solid #e5e7eb;
        }

        .receipt-info-label {
            font-weight: bold;
            width: 30%;
            color: #374151;
        }

        .receipt-info-value {
            width: 70%;
        }

        .amount-section {
            background-color: #f3f4f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .amount-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .amount-label {
            display: table-cell;
            font-weight: bold;
            width: 70%;
        }

        .amount-value {
            display: table-cell;
            text-align: right;
            width: 30%;
        }

        .total-amount {
            border-top: 2px solid #2563eb;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
            color: #2563eb;
        }

        .payment-status {
            text-align: center;
            margin: 20px 0;
            padding: 10px;
            border-radius: 5px;
        }

        .payment-status.paid {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .payment-status.unpaid {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #f59e0b;
        }

        .sponsors-section {
            margin: 20px 0;
        }

        .sponsors-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }

        .sponsor-item {
            margin-bottom: 8px;
            padding: 5px;
            background-color: #f9fafb;
            border-radius: 3px;
        }

        .notes-section {
            margin: 20px 0;
        }

        .notes-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }

        .notes-content {
            background-color: #f9fafb;
            padding: 10px;
            border-radius: 3px;
            border-left: 4px solid #2563eb;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        .qr-code {
            text-align: center;
            margin: 20px 0;
        }

        .booking-id {
            font-family: 'Courier New', monospace;
            background-color: #f3f4f6;
            padding: 2px 5px;
            border-radius: 3px;
        }

        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div class="church-name">{{ $churchInfo['name'] ?? 'Our Church' }}</div>
        <div class="church-address">
            {{ $churchInfo['address'] ?? 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite' }}<br>
            Phone: {{ $churchInfo['phone'] ?? '+63 46 416 2345' }} | Email:
            {{ $churchInfo['email'] ?? 'contact@saintpaulparish.ph' }}
        </div>
        <div class="receipt-title">SACRAMENT BOOKING RECEIPT</div>
    </div>

    <!-- Receipt Information -->
    <div class="receipt-info">
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Receipt No:</div>
            <div class="receipt-info-cell receipt-info-value">
                <span class="booking-id">{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Date Issued:</div>
            <div class="receipt-info-cell receipt-info-value">{{ now()->format('F j, Y g:i A') }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Parishioner:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->parishioner->full_name }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Email:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->parishioner->email }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Phone:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->parishioner->phone }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Status:</div>
            <div class="receipt-info-cell receipt-info-value">
                @if ($booking->parishioner->is_taga_langkaan)
                    <strong>Taga Langkaan</strong>
                @else
                    Parishioner
                @endif
            </div>
        </div>
    </div>

    <!-- Booking Details -->
    <div class="receipt-info">
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Sacrament:</div>
            <div class="receipt-info-cell receipt-info-value"><strong>{{ $booking->sacrament_display_name }}</strong>
            </div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Requested Date:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->requested_date->format('F j, Y (l)') }}
            </div>
        </div>
        @if ($booking->time_slot)
            <div class="receipt-info-row">
                <div class="receipt-info-cell receipt-info-label">Time Slot:</div>
                <div class="receipt-info-cell receipt-info-value">{{ $booking->time_slot }}</div>
            </div>
        @endif
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Number of People:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->number_of_people }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Booking Status:</div>
            <div class="receipt-info-cell receipt-info-value">
                <strong
                    style="color:
                    @if ($booking->status === 'pending') #f59e0b
                    @elseif($booking->status === 'accepted') #10b981
                    @elseif($booking->status === 'completed') #8b5cf6
                    @elseif($booking->status === 'rejected') #ef4444
                    @else #6b7280 @endif
                ">{{ ucfirst($booking->status) }}</strong>
            </div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Booking Date:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->created_at->format('F j, Y g:i A') }}</div>
        </div>
    </div>

    <!-- Sponsors (if applicable) -->
    @if ($booking->sponsors && count($booking->sponsors) > 0)
        <div class="sponsors-section">
            <div class="sponsors-title">Sponsors/Godparents</div>
            @foreach ($booking->sponsors as $sponsor)
                @if (!empty($sponsor['name']))
                    <div class="sponsor-item">
                        <strong>{{ $sponsor['name'] }}</strong>
                        @if (!empty($sponsor['relationship']))
                            - {{ $sponsor['relationship'] }}
                        @endif
                        @if (!empty($sponsor['contact']))
                            <br><small>Contact: {{ $sponsor['contact'] }}</small>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    <!-- Amount Section -->
    @if ($booking->amount)
        <div class="amount-section">
            <div class="amount-row">
                <div class="amount-label">{{ $booking->sacrament_display_name }} Fee:</div>
                <div class="amount-value">₱{{ number_format($booking->amount, 2) }}</div>
            </div>
            <div class="amount-row total-amount">
                <div class="amount-label">Total Amount:</div>
                <div class="amount-value">₱{{ number_format($booking->amount, 2) }}</div>
            </div>
        </div>
    @endif

    <!-- Payment Status -->
    <div class="payment-status {{ $booking->payment_status === 'paid_on_site' ? 'paid' : 'unpaid' }}">
        <strong>Payment Status:
            {{ $booking->payment_status === 'paid_on_site' ? 'Paid' : ucfirst(str_replace('_', ' ', $booking->payment_status)) }}</strong>
        @if ($booking->payment_status === 'paid_on_site' && $booking->payment_date)
            <br><small>Paid on: {{ $booking->payment_date->format('F j, Y g:i A') }}</small>
        @endif
        @if ($booking->payment_status === 'unpaid' && $booking->amount)
            <br><small>Please settle payment at the parish office</small>
        @endif
    </div>

    <!-- Notes -->
    @if ($booking->notes)
        <div class="notes-section">
            <div class="notes-title">Special Notes</div>
            <div class="notes-content">{{ $booking->notes }}</div>
        </div>
    @endif

    <!-- Requirements -->
    @if ($booking->requirements_uploaded && count($booking->requirements_uploaded) > 0)
        <div class="notes-section">
            <div class="notes-title">Documents Submitted</div>
            <div class="notes-content">
                {{ count($booking->requirements_uploaded) }} document(s) uploaded with this booking.
            </div>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p><strong>Important Notes:</strong></p>
        <p>• Please bring this receipt when visiting the parish office</p>
        <p>• Contact us at {{ $churchInfo['phone'] ?? '+63 46 416 2345' }} for any questions</p>
        <p>• This is a computer-generated receipt and does not require a signature</p>
        <br>
        <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
        <p>Thank you for choosing Saint Paul Parish Church</p>
    </div>
</body>

</html>
