<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payment Receipt - {{ $booking->sacrament_display_name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #10b981;
            padding-bottom: 20px;
        }

        .church-name {
            font-size: 18px;
            font-weight: bold;
            color: #10b981;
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

        .paid-stamp {
            background-color: #d1fae5;
            color: #065f46;
            border: 2px solid #10b981;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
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
            background-color: #f0fdf4;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            border: 1px solid #10b981;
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
            border-top: 2px solid #10b981;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #10b981;
        }

        .payment-details {
            background-color: #f9fafb;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            border-left: 4px solid #10b981;
        }

        .payment-details-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #374151;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        .booking-id {
            font-family: 'Courier New', monospace;
            background-color: #f3f4f6;
            padding: 2px 5px;
            border-radius: 3px;
        }

        .thank-you {
            background-color: #eff6ff;
            border: 1px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
            color: #1e40af;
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
        <div class="receipt-title">OFFICIAL PAYMENT RECEIPT</div>
    </div>

    <!-- PAID Stamp -->
    <div class="paid-stamp">
        ✓ PAYMENT RECEIVED
    </div>

    <!-- Receipt Information -->
    <div class="receipt-info">
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Receipt No:</div>
            <div class="receipt-info-cell receipt-info-value">
                <span class="booking-id">PAY-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Date Issued:</div>
            <div class="receipt-info-cell receipt-info-value">{{ now()->format('F j, Y g:i A') }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Payment Date:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->payment_date->format('F j, Y') }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Paid By:</div>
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
    </div>

    <!-- Service Details -->
    <div class="receipt-info">
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Service:</div>
            <div class="receipt-info-cell receipt-info-value"><strong>{{ $booking->sacrament_display_name }}</strong>
            </div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Service Date:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->requested_date->format('F j, Y (l)') }}
            </div>
        </div>
        @if ($booking->time_slot)
            <div class="receipt-info-row">
                <div class="receipt-info-cell receipt-info-label">Time:</div>
                <div class="receipt-info-cell receipt-info-value">{{ $booking->time_slot }}</div>
            </div>
        @endif
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Number of People:</div>
            <div class="receipt-info-cell receipt-info-value">{{ $booking->number_of_people }}</div>
        </div>
        <div class="receipt-info-row">
            <div class="receipt-info-cell receipt-info-label">Booking Reference:</div>
            <div class="receipt-info-cell receipt-info-value">
                <span class="booking-id">{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
    </div>

    <!-- Amount Section -->
    <div class="amount-section">
        <div class="amount-row">
            <div class="amount-label">{{ $booking->sacrament_display_name }} Fee:</div>
            <div class="amount-value">₱{{ number_format($booking->amount, 2) }}</div>
        </div>
        <div class="amount-row total-amount">
            <div class="amount-label">Total Amount Paid:</div>
            <div class="amount-value">₱{{ number_format($booking->amount, 2) }}</div>
        </div>
    </div>

    <!-- Payment Details -->
    <div class="payment-details">
        <div class="payment-details-title">Payment Information</div>
        <div class="receipt-info">
            <div class="receipt-info-row">
                <div class="receipt-info-cell receipt-info-label">Payment Method:</div>
                <div class="receipt-info-cell receipt-info-value">{{ $booking->payment_method ?? 'Cash' }}</div>
            </div>
            <div class="receipt-info-row">
                <div class="receipt-info-cell receipt-info-label">Payment Status:</div>
                <div class="receipt-info-cell receipt-info-value">
                    <strong style="color: #10b981;">{{ ucfirst($booking->payment_status) }}</strong>
                </div>
            </div>
            @if ($booking->payment_reference)
                <div class="receipt-info-row">
                    <div class="receipt-info-cell receipt-info-label">Reference:</div>
                    <div class="receipt-info-cell receipt-info-value">{{ $booking->payment_reference }}</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Thank You Message -->
    <div class="thank-you">
        <strong>Thank you for your payment!</strong><br>
        Your {{ strtolower($booking->sacrament_display_name) }} booking is now confirmed.
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>Important Information:</strong></p>
        <p>• This is an official receipt for payment received</p>
        <p>• Please keep this receipt for your records</p>
        <p>• Present this receipt on your scheduled {{ strtolower($booking->sacrament_display_name) }} date</p>
        <p>• For any concerns, contact us at {{ $churchInfo['phone'] ?? '+63 46 416 2345' }}</p>
        <br>
        <p>Receipt generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
        <p><em>"May God's blessings be with you and your family"</em></p>
    </div>
</body>

</html>
