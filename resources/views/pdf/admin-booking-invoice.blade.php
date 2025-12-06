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

        /* Header Section */
        .invoice-header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }

        .church-info {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }

        .church-name {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .church-tagline {
            font-size: 10px;
            color: #333;
            font-style: italic;
            margin-bottom: 12px;
        }

        .church-contact {
            font-size: 9px;
            color: #333;
            line-height: 1.4;
        }

        .invoice-title {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            text-align: right;
        }

        .invoice-number {
            font-size: 24px;
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }

        .invoice-label {
            font-size: 12px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .invoice-date {
            font-size: 10px;
            color: #333;
            margin-top: 8px;
        }

        /* Admin Badge */
        .admin-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #000;
            color: white;
            padding: 8px 15px;
            border-radius: 0;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Bill To Section */
        .bill-to-section {
            display: table;
            width: 100%;
            margin: 30px 0;
        }

        .bill-to {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .booking-info {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #000;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
        }

        .info-item {
            margin-bottom: 6px;
            font-size: 10px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 90px;
        }

        .info-value {
            color: #333;
        }

        /* Status Badge */
        .status-badge {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #000;
        }

        .status-pending {
            color: #000;
        }

        .status-accepted {
            color: #000;
        }

        .status-completed {
            color: #000;
        }

        .status-cancelled {
            color: #000;
        }

        .status-rejected {
            color: #000;
        }

        /* Services Table */
        .services-table {
            width: 100%;
            margin: 30px 0;
            border-collapse: collapse;
            background: #fff;
        }

        .services-table th {
            background-color: #000;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .services-table td {
            padding: 15px;
            border-bottom: 1px solid #000;
            font-size: 10px;
            vertical-align: top;
        }

        .services-table tr:nth-child(even) {
            background-color: #fff;
        }

        .service-description {
            font-weight: bold;
            color: #000;
            margin-bottom: 4px;
        }

        .service-details {
            color: #333;
            font-size: 9px;
            line-height: 1.4;
        }

        .amount {
            text-align: right;
            font-weight: bold;
            color: #000;
        }

        /* Total Section */
        .total-section {
            margin-top: 20px;
            border-top: 2px solid #000;
        }

        .total-row {
            display: table;
            width: 100%;
            padding: 8px 0;
        }

        .total-label {
            display: table-cell;
            text-align: right;
            padding-right: 20px;
            font-weight: bold;
            color: #000;
        }

        .total-amount {
            display: table-cell;
            text-align: right;
            width: 120px;
            font-weight: bold;
            color: #000;
        }

        .grand-total {
            background-color: #000;
            color: white;
            padding: 15px;
            margin-top: 10px;
        }

        .grand-total .total-label,
        .grand-total .total-amount {
            color: white;
            font-size: 14px;
            font-weight: bold;
        }

        /* Admin Info Section */
        .admin-section {
            background-color: #fff;
            border: 1px solid #000;
            border-radius: 0;
            padding: 20px;
            margin: 25px 0;
        }

        .admin-section h3 {
            color: #000;
            font-size: 12px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: bold;
        }

        /* Sacrament Details */
        .sacrament-details {
            background-color: #fff;
            border: 1px solid #000;
            border-radius: 0;
            padding: 20px;
            margin: 25px 0;
        }

        .sacrament-details h3 {
            color: #000;
            font-size: 12px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: bold;
        }

        .details-grid {
            display: table;
            width: 100%;
        }

        .details-row {
            display: table-row;
        }

        .details-cell {
            display: table-cell;
            padding: 6px 12px 6px 0;
            width: 50%;
            font-size: 10px;
            vertical-align: top;
        }

        .details-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 2px;
        }

        .details-value {
            color: #333;
        }

        /* Documents Section */
        .documents-section {
            background-color: #fff;
            border: 1px solid #000;
            border-radius: 0;
            padding: 20px;
            margin: 25px 0;
        }

        .documents-section h3 {
            color: #000;
            font-size: 12px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: bold;
        }

        .document-list {
            list-style: none;
            padding: 0;
        }

        .document-item {
            padding: 8px 0;
            border-bottom: 1px solid #000;
            font-size: 10px;
            color: #333;
        }

        .document-item:last-child {
            border-bottom: none;
        }

        /* Footer */
        .invoice-footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 9px;
        }

        .footer-note {
            background-color: #fff;
            border: 1px solid #000;
            border-radius: 0;
            padding: 15px;
            margin: 20px 0;
            color: #000;
        }

        .footer-note h4 {
            font-size: 11px;
            margin-bottom: 8px;
            color: #000;
            font-weight: bold;
        }

        .footer-note ul {
            list-style: none;
            padding-left: 0;
        }

        .footer-note li {
            margin: 4px 0;
            padding-left: 15px;
            position: relative;
            color: #333;
            font-size: 9px;
        }

        .footer-note li:before {
            content: "•";
            color: #000;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        /* Print Styles */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .invoice-container {
                padding: 0;
            }

            .admin-badge {
                position: relative;
                top: auto;
                right: auto;
                float: right;
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <!-- Admin Badge -->
        <div class="admin-badge">Admin Copy</div>

        <!-- Header -->
        <div class="invoice-header">
            <div class="church-info">
                <div class="church-name">{{ $churchInfo['name'] ?? 'Saint Paul Parish Church' }}</div>
                <div class="church-tagline">"Faith • Hope • Love"</div>
                <div class="church-contact">
                    {{ $churchInfo['address'] ?? 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite' }}<br>
                    Phone: {{ $churchInfo['phone'] ?? '+63 46 416 2345' }}<br>
                    Email: {{ $churchInfo['email'] ?? 'contact@saintpaulparish.ph' }}
                </div>
            </div>
            <div class="invoice-title">
                <div class="invoice-number">INVOICE</div>
                <div class="invoice-label">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="invoice-date">{{ now()->format('F j, Y') }}</div>
            </div>
        </div>

        <!-- Bill To Section -->
        <div class="bill-to-section">
            <div class="bill-to">
                <div class="section-title">Parishioner Information</div>
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $booking->parishioner->full_name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $booking->parishioner->email }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $booking->parishioner->phone }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="info-value">
                        @if ($booking->parishioner->is_taga_langkaan)
                            <strong>Taga Langkaan</strong>
                        @else
                            Parishioner
                        @endif
                    </span>
                </div>
            </div>
            <div class="booking-info">
                <div class="section-title">Booking Information</div>
                <div class="info-item">
                    <span class="info-label">Booking ID:</span>
                    <span class="info-value">#{{ $booking->id }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Date Booked:</span>
                    <span class="info-value">{{ $booking->created_at->format('F j, Y g:i A') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Payment:</span>
                    <span class="info-value">
                        @if ($booking->payment_status === 'paid_on_site')
                            <strong>Paid</strong>
                        @else
                            {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                        @endif
                    </span>
                </div>
                @if ($booking->requested_date)
                    <div class="info-item">
                        <span class="info-label">Service Date:</span>
                        <span
                            class="info-value">{{ \Carbon\Carbon::parse($booking->requested_date)->format('F j, Y (l)') }}</span>
                    </div>
                @endif
                @if ($booking->time_slot)
                    <div class="info-item">
                        <span class="info-label">Time Slot:</span>
                        <span class="info-value">{{ $booking->time_slot }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Services Table -->
        <table class="services-table">
            <thead>
                <tr>
                    <th style="width: 50%">Service Description</th>
                    <th style="width: 15%">Participants</th>
                    <th style="width: 20%">Date & Time</th>
                    <th style="width: 15%" class="amount">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="service-description">{{ $booking->sacrament_display_name }}</div>
                        <div class="service-details">
                            Sacrament service including ceremony, documentation, and pastoral guidance.<br>
                            Booking processed by administrative staff.
                        </div>
                    </td>
                    <td>{{ $booking->number_of_people }}</td>
                    <td>
                        {{ $booking->requested_date ? \Carbon\Carbon::parse($booking->requested_date)->format('M j, Y') : 'TBD' }}<br>
                        <small>{{ $booking->time_slot ?: 'TBD' }}</small>
                    </td>
                    <td class="amount">
                        @if ($booking->amount)
                            ₱{{ number_format($booking->amount, 2) }}
                        @else
                            ₱0.00
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Subtotal:</div>
                <div class="total-amount">
                    @if ($booking->amount)
                        ₱{{ number_format($booking->amount, 2) }}
                    @else
                        ₱0.00
                    @endif
                </div>
            </div>
            <div class="grand-total">
                <div class="total-row">
                    <div class="total-label">Total Amount:</div>
                    <div class="total-amount">
                        @if ($booking->amount)
                            ₱{{ number_format($booking->amount, 2) }}
                        @else
                            ₱0.00
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Section -->
        @if ($booking->processed_by || $booking->processed_at)
            <div class="admin-section">
                <h3>Administrative Information</h3>
                <div class="details-grid">
                    @if ($booking->processed_by)
                        <div class="details-row">
                            <div class="details-cell">
                                <div class="details-label">Processed By:</div>
                                <div class="details-value">Staff ID: {{ $booking->processed_by }}</div>
                            </div>
                        </div>
                    @endif
                    @if ($booking->processed_at)
                        <div class="details-row">
                            <div class="details-cell">
                                <div class="details-label">Processed At:</div>
                                <div class="details-value">
                                    {{ \Carbon\Carbon::parse($booking->processed_at)->format('F j, Y g:i A') }}</div>
                            </div>
                        </div>
                    @endif
                    @if ($booking->rejection_reason)
                        <div class="details-row">
                            <div class="details-cell">
                                <div class="details-label">Rejection Reason:</div>
                                <div class="details-value">{{ $booking->rejection_reason }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Sacrament Specific Details -->
        @if ($booking->sacrament_specific_data)
            <div class="sacrament-details">
                <h3>Sacrament Details</h3>
                <div class="details-grid">
                    @php
                        $data = is_array($booking->sacrament_specific_data)
                            ? $booking->sacrament_specific_data
                            : json_decode($booking->sacrament_specific_data, true);
                    @endphp
                    @if ($data)
                        @foreach ($data as $key => $value)
                            @if ($value && $key !== 'taga_langkaan')
                                <div class="details-row">
                                    <div class="details-cell">
                                        <div class="details-label">{{ ucwords(str_replace('_', ' ', $key)) }}:</div>
                                        <div class="details-value">{{ $value }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        @endif

        <!-- Documents Section -->
        @if ($booking->requirements_uploaded && count($booking->requirements_uploaded) > 0)
            <div class="documents-section">
                <h3>Uploaded Documents</h3>
                <ul class="document-list">
                    @foreach ($booking->requirements_uploaded as $filename)
                        <li class="document-item">{{ basename($filename) }}</li>
                    @endforeach
                </ul>
                <p style="margin-top: 10px; font-size: 9px; color: #7c3aed;">
                    {{ count($booking->requirements_uploaded) }} document(s) uploaded with this booking.
                </p>
            </div>
        @endif

        <!-- Special Notes -->
        @if ($booking->notes)
            <div class="sacrament-details">
                <h3>Special Notes</h3>
                <p style="color: #333; font-size: 10px; line-height: 1.6;">{{ $booking->notes }}</p>
            </div>
        @endif

        <!-- Footer Notes -->
        <div class="footer-note">
            <h4>Administrative Notes</h4>
            <ul>
                <li>This is an administrative copy for parish records</li>
                <li>Verify parishioner identity before providing services</li>
                <li>Ensure all required documents are collected</li>
                <li>Update booking status after service completion</li>
                <li>File this invoice in the appropriate sacrament records</li>
            </ul>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <p><strong>ADMINISTRATIVE COPY - FOR PARISH OFFICE USE ONLY</strong></p>
            <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }} |
                {{ $churchInfo['name'] ?? 'Saint Paul Parish Church' }}</p>
            <p>This document contains confidential parishioner information.</p>
        </div>
    </div>
</body>

</html>
