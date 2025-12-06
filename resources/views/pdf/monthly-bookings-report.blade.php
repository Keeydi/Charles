<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Monthly Bookings Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            margin: 0;
            padding: 15px;
            color: #111827;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #6366f1;
            padding-bottom: 15px;
        }

        .church-name {
            font-size: 16px;
            font-weight: bold;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .church-address {
            font-size: 9px;
            color: #4b5563;
            margin-bottom: 8px;
        }

        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
            margin-top: 6px;
        }

        .report-period {
            font-size: 10px;
            color: #374151;
            margin-top: 2px;
        }

        .report-info {
            margin-bottom: 16px;
            background-color: #f9fafb;
            padding: 10px;
            border-radius: 3px;
            border: 1px solid #e5e7eb;
        }

        .summary-grid {
            display: table;
            width: 100%;
            margin-bottom: 16px;
        }

        .summary-row {
            display: table-row;
        }

        .summary-cell {
            display: table-cell;
            width: 25%;
            padding: 8px;
            background-color: #eef2ff;
            border: 1px solid #e5e7eb;
            text-align: center;
        }

        .summary-value {
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
        }

        .summary-label {
            font-size: 9px;
            color: #4b5563;
            margin-top: 2px;
        }

        .bookings-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .bookings-table th {
            background-color: #6366f1;
            color: #ffffff;
            padding: 6px 4px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }

        .bookings-table td {
            padding: 4px 4px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 9px;
        }

        .bookings-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .status-badge {
            display: inline-block;
            padding: 1px 4px;
            border-radius: 2px;
            font-size: 8px;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-accepted {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-rejected,
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .status-rescheduled {
            background-color: #e0f2fe;
            color: #075985;
        }

        .payment-unpaid {
            background-color: #fef3c7;
            color: #92400e;
        }

        .payment-paid_on_site {
            background-color: #dcfce7;
            color: #166534;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            margin: 14px 0 6px;
        }

        .policies {
            font-size: 9px;
            line-height: 1.5;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 3px;
            padding: 8px;
        }

        .policies ul {
            margin: 4px 0 0 16px;
            padding: 0;
        }

        .policies li {
            margin-bottom: 2px;
        }

        .footer {
            margin-top: 18px;
            text-align: center;
            font-size: 8px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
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
    @php
        $monthLabel = $startOfMonth->format('F Y');
        $totalBookings = $bookings->count();
        $acceptedCount = $bookings->where('status', 'accepted')->count();
        $pendingCount = $bookings->where('status', 'pending')->count();
        $cancelledCount = $bookings->whereIn('status', ['cancelled', 'rejected'])->count();
        $paidCount = $bookings->where('payment_status', 'paid_on_site')->count();
        $totalAmount = $bookings->where('payment_status', 'paid_on_site')->sum('amount');
    @endphp

    <!-- Header -->
    <div class="header">
        <div class="church-name">{{ $churchInfo['name'] ?? 'Saint Paul Parish Church' }}</div>
        <div class="church-address">
            {{ $churchInfo['address'] ?? 'Juanito R. Remulla Sr. Rd, Dasmariñas, Cavite' }}<br>
            Phone: {{ $churchInfo['phone'] ?? '+63 46 416 2345' }} |
            Email: {{ $churchInfo['email'] ?? 'contact@saintpaulparish.ph' }}
        </div>
        <div class="report-title">MONTHLY SACRAMENT BOOKINGS REPORT</div>
        <div class="report-period">Reporting Period: {{ $monthLabel }}</div>
    </div>

    <!-- Report Info -->
    <div class="report-info">
        <strong>Generated on:</strong> {{ $generatedAt->format('F j, Y \a\t g:i A') }}<br>
        <strong>Total Bookings this Month:</strong> {{ $totalBookings }}<br>
        <strong>Report Scope:</strong> All sacrament bookings with requested dates from
        {{ $startOfMonth->format('F j, Y') }} to {{ $endOfMonth->format('F j, Y') }}.
    </div>

    <!-- Summary -->
    <div class="summary-grid">
        <div class="summary-row">
            <div class="summary-cell">
                <div class="summary-value">{{ $totalBookings }}</div>
                <div class="summary-label">Total Bookings</div>
            </div>
            <div class="summary-cell">
                <div class="summary-value">{{ $acceptedCount }}</div>
                <div class="summary-label">Accepted</div>
            </div>
            <div class="summary-cell">
                <div class="summary-value">{{ $pendingCount }}</div>
                <div class="summary-label">Pending</div>
            </div>
            <div class="summary-cell">
                <div class="summary-value">{{ $paidCount }}</div>
                <div class="summary-label">Paid On-Site</div>
            </div>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="section-title">Detailed Monthly Bookings</div>
    <table class="bookings-table">
        <thead>
            <tr>
                <th style="width: 12%;">Date</th>
                <th style="width: 10%;">Time</th>
                <th style="width: 16%;">Sacrament</th>
                <th style="width: 22%;">Parishioner</th>
                <th style="width: 10%;">People</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Payment</th>
                <th style="width: 10%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                @php
                    $statusClass = 'status-' . ($booking->status ?? 'pending');
                    $paymentClass = 'payment-' . ($booking->payment_status ?? 'unpaid');
                @endphp
                <tr>
                    <td>{{ optional($booking->requested_date)->format('M j, Y') ?? '—' }}</td>
                    <td>
                        @if ($booking->time_slot)
                            {{ \Carbon\Carbon::parse($booking->time_slot)->format('g:i A') }}
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $booking->sacramentConfig->sacrament_display_name ?? ucfirst(str_replace('_', ' ', $booking->sacrament_type)) }}</td>
                    <td>
                        @if ($booking->parishioner)
                            {{ $booking->parishioner->full_name }}<br>
                            <span style="font-size: 8px; color:#6b7280;">{{ $booking->parishioner->email }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td style="text-align:center;">
                        {{ $booking->number_of_people ?? 1 }}
                    </td>
                    <td>
                        <span class="status-badge {{ $statusClass }}">
                            {{ ucfirst($booking->status ?? 'pending') }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge {{ $paymentClass }}">
                            {{ $booking->payment_status ? str_replace('_', ' ', ucfirst($booking->payment_status)) : 'Unpaid' }}
                        </span>
                    </td>
                    <td style="text-align:right;">
                        @if ($booking->payment_status === 'paid_on_site' && $booking->amount)
                            ₱{{ number_format($booking->amount, 2) }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:10px; color:#6b7280;">
                        No bookings found for this month.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Financial Summary -->
    <div class="section-title">Financial Summary</div>
    <table class="bookings-table">
        <thead>
            <tr>
                <th style="width: 25%;">Metric</th>
                <th style="width: 75%;">Value</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Paid Bookings</td>
                <td>{{ $paidCount }}</td>
            </tr>
            <tr>
                <td>Total Amount Collected (On-Site)</td>
                <td>₱{{ number_format($totalAmount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Booking Policies Section -->
    <div class="section-title">Parish Booking Policies (Summary)</div>
    <div class="policies">
        <p>
            The following booking guidelines are applied to all sacrament reservations generated in this report.
        </p>
        <ul>
            <li>Bookings must be made only for future dates; past dates are not allowed for new reservations.</li>
            <li>Specific sacraments (e.g. weddings, baptisms, blessings) follow parish-approved schedules and maximum capacity per day.</li>
            <li>Required documents must be submitted before the scheduled sacrament, as indicated in the online booking form.</li>
            <li>Rescheduling and cancellation are subject to parish approval and time-based policies (e.g. advance notice requirements).</li>
            <li>On-site payments are logged with an official receipt number; payments are generally non-refundable once the sacrament is confirmed, following parish policy.</li>
            <li>All personal data in this report is handled in accordance with the Parish Data Privacy Notice and RA 10173 (Data Privacy Act of 2012).</li>
        </ul>
    </div>

    <!-- Footer -->
    <div class="footer">
        Monthly Bookings Report – {{ $monthLabel }}<br>
        Generated by the Parish Booking System for internal use only.
    </div>
</body>

</html>







