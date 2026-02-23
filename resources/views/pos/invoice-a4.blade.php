<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $sale->invoice_number }} - A4 Print</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            padding: 20mm;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #28a745;
        }

        .company-info h1 {
            font-size: 32px;
            color: #28a745;
            margin-bottom: 5px;
        }

        .company-info p {
            font-size: 14px;
            color: #666;
            margin: 3px 0;
        }

        .invoice-details {
            text-align: right;
        }

        .invoice-details h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 10px;
        }

        .invoice-details p {
            font-size: 13px;
            margin: 5px 0;
            color: #666;
        }

        .invoice-details .invoice-number {
            font-size: 16px;
            font-weight: bold;
            color: #28a745;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .info-block h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .info-block p {
            font-size: 14px;
            margin: 5px 0;
            color: #333;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }

        .items-table thead {
            background: #28a745;
            color: white;
        }

        .items-table th {
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
        }

        .items-table th.text-center {
            text-align: center;
        }

        .items-table th.text-right {
            text-align: right;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 13px;
        }

        .items-table td.text-center {
            text-align: center;
        }

        .items-table td.text-right {
            text-align: right;
        }

        .items-table tbody tr:hover {
            background: #f8f9fa;
        }

        .product-name {
            font-weight: 600;
            color: #333;
        }

        .product-code {
            font-size: 11px;
            color: #999;
            display: block;
            margin-top: 3px;
        }

        .totals-section {
            margin-left: auto;
            width: 300px;
            margin-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 14px;
        }

        .total-row.subtotal {
            border-top: 1px solid #e0e0e0;
        }

        .total-row.grand-total {
            border-top: 3px solid #28a745;
            border-bottom: 3px solid #28a745;
            padding: 15px 0;
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .total-row.grand-total .amount {
            color: #28a745;
        }

        .payment-info {
            margin: 30px 0;
            padding: 20px;
            background: #e8f5e9;
            border-left: 4px solid #28a745;
            border-radius: 5px;
        }

        .payment-info h3 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #333;
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin: 8px 0;
        }

        .payment-row .label {
            color: #666;
        }

        .payment-row .value {
            font-weight: 600;
            color: #333;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
        }

        .footer p {
            font-size: 13px;
            color: #666;
            margin: 5px 0;
        }

        .footer .thank-you {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 10px;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-primary {
            background: #cce5ff;
            color: #004085;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .invoice-container {
                box-shadow: none;
                padding: 15mm;
            }

            @page {
                size: A4;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .print-btn:hover {
            background: #218838;
        }
    </style>
</head>

<body>
    @php
        $currency = $settings->currency ?? '₹';
    @endphp
    <button class="print-btn no-print" onclick="window.print()">🖨️ Print Invoice</button>

    <div class="invoice-container">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="company-info">
                @if($settings && $settings->store_logo)
                    <img src="{{ asset('storage/' . $settings->store_logo) }}" alt="Logo" style="max-height: 80px; margin-bottom: 10px;">
                @else
                    <h1>🛒</h1>
                @endif
                <h1>{{ strtoupper($settings->store_name ?? 'GROSTORE') }}</h1>
                <p><strong>Point of Sale System</strong></p>
                @if($settings && $settings->store_address)
                    <p>{{ $settings->store_address }}</p>
                @endif
                @if($settings && $settings->store_email)
                    <p>Email: {{ $settings->store_email }}</p>
                @endif
                @if($settings && $settings->store_phone)
                    <p>Phone: {{ $settings->store_phone }}</p>
                @endif
                @if($settings && $settings->gst_number)
                    <p>GST: {{ $settings->gst_number }}</p>
                @endif
            </div>
            <div class="invoice-details">
                <h2>INVOICE</h2>
                <p class="invoice-number">{{ $sale->invoice_number }}</p>
                <p><strong>Date:</strong> {{ $sale->created_at->format('M d, Y') }}</p>
                <p><strong>Time:</strong> {{ $sale->created_at->format('H:i:s') }}</p>
            </div>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-block">
                <h3>Cashier Details</h3>
                <p><strong>Name:</strong> {{ $sale->cashier->name }}</p>
                <p><strong>Email:</strong> {{ $sale->cashier->email }}</p>
            </div>
            <div class="info-block">
                <h3>Payment Information</h3>
                <p><strong>Method:</strong> 
                    <span class="badge badge-{{ $sale->payment_method == 'cash' ? 'success' : ($sale->payment_method == 'card' ? 'primary' : 'info') }}">
                        {{ strtoupper($sale->payment_method) }}
                    </span>
                </p>
                @if($sale->customer_name)
                <p><strong>Customer:</strong> {{ $sale->customer_name }}</p>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 40%;">Product Details</th>
                    <th class="text-center" style="width: 10%;">Qty</th>
                    <th class="text-right" style="width: 15%;">Unit Price</th>
                    <th class="text-right" style="width: 15%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <span class="product-name">{{ $item->product->name }}</span>
                        @if($item->variation_name)
                            <span class="product-code" style="color: #28a745; font-weight: 600;">({{ $item->variation_name }})</span>
                        @endif
                        <span class="product-code">Code: {{ $item->product->item_code }}</span>
                        @if($item->gst_rate > 0)
                            <span class="product-code" style="color: #666;">GST {{ number_format($item->gst_rate, 2) }}%: {{ $currency }}{{ number_format($item->gst_amount, 2) }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ $currency }}{{ number_format($item->price, 2) }}</td>
                    <td class="text-right"><strong>{{ $currency }}{{ number_format($item->subtotal, 2) }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-section">
            <div class="total-row subtotal">
                <span>Subtotal:</span>
                <span>{{ $currency }}{{ number_format($sale->subtotal, 2) }}</span>
            </div>

            @if($sale->tax_amount > 0)
            <div class="total-row">
                <span>Tax (GST):</span>
                <span>{{ $currency }}{{ number_format($sale->tax_amount, 2) }}</span>
            </div>
            @endif

            @if($sale->discount > 0)
            <div class="total-row">
                <span>Discount:</span>
                <span style="color: #dc3545;">-{{ $currency }}{{ number_format($sale->discount, 2) }}</span>
            </div>
            @endif

            <div class="total-row grand-total">
                <span>TOTAL AMOUNT:</span>
                <span class="amount">{{ $currency }}{{ number_format($sale->total, 2) }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        @if($sale->payment_method == 'cash')
        <div class="payment-info">
            <h3>Cash Payment Details</h3>
            <div class="payment-row">
                <span class="label">Amount Received:</span>
                <span class="value">{{ $currency }}{{ number_format($sale->received_amount ?? $sale->paid_amount, 2) }}</span>
            </div>
            <div class="payment-row">
                <span class="label">Change Given:</span>
                <span class="value">{{ $currency }}{{ number_format($sale->change_amount, 2) }}</span>
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p class="thank-you">Thank You For Your Business!</p>
            <p>Please visit again. @if($settings && $settings->store_email)For any queries, contact us at {{ $settings->store_email }}@endif</p>
            <p style="margin-top: 20px; font-size: 11px; color: #999;">
                This is a computer-generated invoice and does not require a signature.
            </p>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional)
        window.onload = function() {
            // Uncomment the line below to auto-print when page loads
            // setTimeout(function() { window.print(); }, 500);
        };
    </script>
</body>

</html>
