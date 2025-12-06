<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Inventory Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            margin: 0;
            padding: 15px;
            color: #333;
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
            margin-bottom: 5px;
        }

        .church-address {
            font-size: 9px;
            color: #666;
            margin-bottom: 10px;
        }

        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #1f2937;
            margin-top: 10px;
        }

        .report-info {
            margin-bottom: 20px;
            background-color: #f8fafc;
            padding: 10px;
            border-radius: 3px;
        }

        .summary-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .summary-row {
            display: table-row;
        }

        .summary-cell {
            display: table-cell;
            width: 25%;
            padding: 8px;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
        }

        .summary-label {
            font-size: 9px;
            color: #64748b;
            margin-top: 2px;
        }

        .inventory-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .inventory-table th {
            background-color: #6366f1;
            color: white;
            padding: 6px 4px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }

        .inventory-table td {
            padding: 4px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 9px;
        }

        .inventory-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .category-header {
            background-color: #e0e7ff !important;
            font-weight: bold;
            color: #3730a3;
            text-transform: uppercase;
        }

        .low-stock {
            background-color: #fef3c7 !important;
            color: #92400e;
        }

        .out-of-stock {
            background-color: #fee2e2 !important;
            color: #991b1b;
        }

        .stock-status {
            padding: 2px 4px;
            border-radius: 2px;
            font-size: 8px;
            font-weight: bold;
        }

        .status-normal {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-low {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-out {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .status-inactive {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }

        .page-break {
            page-break-before: always;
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
        <div class="report-title">INVENTORY REPORT</div>
    </div>

    <!-- Report Information -->
    <div class="report-info">
        <strong>Report Generated:</strong> {{ $generated_at->format('F j, Y \a\t g:i A') }}<br>
        <strong>Total Items:</strong> {{ $inventory->count() }}<br>
        <strong>Active Items:</strong> {{ $inventory->where('is_active', true)->count() }}<br>
        <strong>Inactive Items:</strong> {{ $inventory->where('is_active', false)->count() }}
    </div>

    <!-- Summary Statistics -->
    <div class="summary-grid">
        <div class="summary-row">
            <div class="summary-cell">
                <div class="summary-value">{{ $inventory->count() }}</div>
                <div class="summary-label">Total Items</div>
            </div>
            <div class="summary-cell">
                <div class="summary-value">{{ $inventory->where('stock', '>', 0)->count() }}</div>
                <div class="summary-label">In Stock</div>
            </div>
            <div class="summary-cell">
                <div class="summary-value">
                    {{ $inventory->filter(function ($item) {return $item->stock <= $item->low_stock_threshold && $item->stock > 0;})->count() }}
                </div>
                <div class="summary-label">Low Stock</div>
            </div>
            <div class="summary-cell">
                <div class="summary-value">{{ $inventory->where('stock', 0)->count() }}</div>
                <div class="summary-label">Out of Stock</div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <table class="inventory-table">
        <thead>
            <tr>
                <th style="width: 25%">Item Name</th>
                <th style="width: 15%">Category</th>
                <th style="width: 8%">Stock</th>
                <th style="width: 8%">Min. Stock</th>
                <th style="width: 10%">Price</th>
                <th style="width: 10%">Value</th>
                <th style="width: 10%">Status</th>
                <th style="width: 14%">Description</th>
            </tr>
        </thead>
        <tbody>
            @php
                $currentCategory = null;
                $totalValue = 0;
            @endphp

            @foreach ($inventory->sortBy(['category', 'name']) as $item)
                @php
                    $itemValue = $item->stock * $item->price;
                    $totalValue += $itemValue;

                    // Determine stock status
                    if (!$item->is_active) {
                        $stockStatus = 'Inactive';
                        $statusClass = 'status-inactive';
                    } elseif ($item->stock == 0) {
                        $stockStatus = 'Out of Stock';
                        $statusClass = 'status-out';
                    } elseif ($item->stock <= $item->low_stock_threshold) {
                        $stockStatus = 'Low Stock';
                        $statusClass = 'status-low';
                    } else {
                        $stockStatus = 'Normal';
                        $statusClass = 'status-normal';
                    }

                    // Row class for highlighting
                    $rowClass = '';
                    if (!$item->is_active) {
                        $rowClass = '';
                    } elseif ($item->stock == 0) {
                        $rowClass = 'out-of-stock';
                    } elseif ($item->stock <= $item->low_stock_threshold) {
                        $rowClass = 'low-stock';
                    }
                @endphp

                <!-- Category Header -->
                @if ($currentCategory !== $item->category)
                    @php $currentCategory = $item->category; @endphp
                    <tr>
                        <td colspan="8" class="category-header">
                            {{ str_replace('_', ' ', title_case($item->category)) }}
                        </td>
                    </tr>
                @endif

                <tr class="{{ $rowClass }}">
                    <td>{{ $item->name }}</td>
                    <td>{{ str_replace('_', ' ', title_case($item->category)) }}</td>
                    <td style="text-align: center;">{{ $item->stock }}</td>
                    <td style="text-align: center;">{{ $item->low_stock_threshold }}</td>
                    <td style="text-align: right;">₱{{ number_format($item->price, 2) }}</td>
                    <td style="text-align: right;">₱{{ number_format($itemValue, 2) }}</td>
                    <td>
                        <span class="stock-status {{ $statusClass }}">{{ $stockStatus }}</span>
                    </td>
                    <td>{{ Str::limit($item->description, 50) }}</td>
                </tr>
            @endforeach

            <!-- Total Row -->
            <tr style="border-top: 2px solid #6366f1; background-color: #e0e7ff;">
                <td colspan="5" style="text-align: right; font-weight: bold;">TOTAL INVENTORY VALUE:</td>
                <td style="text-align: right; font-weight: bold;">₱{{ number_format($totalValue, 2) }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <!-- Category Summary -->
    <div class="page-break">
        <h3 style="color: #6366f1; margin-bottom: 15px;">Inventory Summary by Category</h3>
        <table class="inventory-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Total Items</th>
                    <th>In Stock</th>
                    <th>Low Stock</th>
                    <th>Out of Stock</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventory->groupBy('category') as $category => $items)
                    @php
                        $totalItems = $items->count();
                        $inStock = $items->where('stock', '>', 0)->count();
                        $lowStock = $items
                            ->filter(function ($item) {
                                return $item->stock <= $item->low_stock_threshold && $item->stock > 0;
                            })
                            ->count();
                        $outOfStock = $items->where('stock', 0)->count();
                        $categoryValue = $items->sum(function ($item) {
                            return $item->stock * $item->price;
                        });
                    @endphp
                    <tr>
                        <td>{{ str_replace('_', ' ', title_case($category)) }}</td>
                        <td style="text-align: center;">{{ $totalItems }}</td>
                        <td style="text-align: center;">{{ $inStock }}</td>
                        <td style="text-align: center;">{{ $lowStock }}</td>
                        <td style="text-align: center;">{{ $outOfStock }}</td>
                        <td style="text-align: right;">₱{{ number_format($categoryValue, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>Legend:</strong></p>
        <p>
            <span class="stock-status status-normal">Normal</span> - Stock above minimum level |
            <span class="stock-status status-low">Low Stock</span> - Stock at or below minimum level |
            <span class="stock-status status-out">Out of Stock</span> - No stock available |
            <span class="stock-status status-inactive">Inactive</span> - Item not currently active
        </p>
        <br>
        <p>Report generated on {{ $generated_at->format('F j, Y \a\t g:i A') }}</p>
        <p>This report contains {{ $inventory->count() }} inventory items with a total value of
            ₱{{ number_format($totalValue, 2) }}</p>
    </div>
</body>

</html>
