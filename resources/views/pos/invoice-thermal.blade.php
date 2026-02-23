<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $sale->invoice_number }} - Thermal Print</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 5mm;
            background: white;
        }

        .receipt {
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 11px;
            margin: 2px 0;
        }

        .info-section {
            margin: 10px 0;
            font-size: 11px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        .items-table {
            width: 100%;
            font-size: 11px;
            margin: 10px 0;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .items-header {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            margin-bottom: 5px;
            padding-bottom: 3px;
            border-bottom: 1px solid #000;
        }

        .item-row {
            margin: 5px 0;
        }

        .item-name {
            font-weight: bold;
        }

        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
        }

        .totals-section {
            font-size: 12px;
            margin: 10px 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .total-row.grand-total {
            font-size: 14px;
            font-weight: bold;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 5px 0;
            margin-top: 10px;
        }

        .payment-section {
            font-size: 11px;
            margin: 10px 0;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 10px;
        }

        .footer p {
            margin: 3px 0;
        }

        @media print {
            body {
                width: 80mm;
                margin: 0;
                padding: 5mm;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }
        }

        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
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
    <button class="print-btn no-print" onclick="window.print()">🖨️ Print</button>

    <div class="receipt">
        <!-- Header -->
        <div class="header">
            @if($settings && $settings->store_logo)
                <img src="{{ asset('storage/' . $settings->store_logo) }}" alt="Logo" style="max-height: 60px; margin-bottom: 5px;">
            @else
                <h1>🛒</h1>
            @endif
            <h1>{{ strtoupper($settings->store_name ?? 'GROSTORE') }}</h1>
            @if($settings && $settings->store_address)
                <p style="font-size: 11px;">{{ $settings->store_address }}</p>
            @endif
            @if($settings && $settings->store_phone)
                <p style="font-size: 11px;">Phone: {{ $settings->store_phone }}</p>
            @endif
            @if($settings && $settings->store_email)
                <p style="font-size: 11px;">Email: {{ $settings->store_email }}</p>
            @endif
            @if($settings && $settings->gst_number)
                <p style="font-size: 11px;">GST: {{ $settings->gst_number }}</p>
            @endif
            <p>Point of Sale System</p>
            <p>Thank You For Shopping!</p>
        </div>

        <!-- Invoice Info -->
        <div class="info-section">
            <div class="info-row">
                <span>Invoice:</span>
                <span><strong>{{ $sale->invoice_number }}</strong></span>
            </div>
            <div class="info-row">
                <span>Date:</span>
                <span>{{ $sale->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span>Cashier:</span>
                <span>{{ $sale->cashier->name }}</span>
            </div>
            @if($sale->customer_name)
            <div class="info-row">
                <span>Customer:</span>
                <span>{{ $sale->customer_name }}</span>
            </div>
            @endif
        </div>

        <!-- Items -->
        <div class="items-table">
            <div class="items-header">
                <span>ITEM</span>
                <span>QTY x PRICE</span>
                <span>TOTAL</span>
            </div>

            @foreach($sale->items as $item)
            <div class="item-row">
                <div class="item-name">
                    {{ $item->product->name }}
                    @if($item->variation_name)
                        <span style="font-size: 10px; color: #666;"> ({{ $item->variation_name }})</span>
                    @endif
                </div>
                <div class="item-details">
                    <span>{{ $item->product->item_code }}</span>
                    <span>{{ $item->quantity }} x {{ $currency }}{{ number_format($item->price, 2) }}</span>
                    <span><strong>{{ $currency }}{{ number_format($item->subtotal, 2) }}</strong></span>
                </div>
                @if($item->gst_rate > 0)
                <div class="item-details" style="font-size: 10px; color: #666; padding-left: 0;">
                    <span></span>
                    <span>GST {{ number_format($item->gst_rate, 2) }}%: {{ $currency }}{{ number_format($item->gst_amount, 2) }}</span>
                    <span></span>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Totals -->
        <div class="totals-section">
            <div class="total-row">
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
                <span>-{{ $currency }}{{ number_format($sale->discount, 2) }}</span>
            </div>
            @endif

            <div class="total-row grand-total">
                <span>TOTAL:</span>
                <span>{{ $currency }}{{ number_format($sale->total, 2) }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="payment-section">
            <div class="total-row">
                <span>Payment Method:</span>
                <span><strong>{{ strtoupper($sale->payment_method) }}</strong></span>
            </div>

            @if($sale->payment_method == 'cash')
            <div class="total-row">
                <span>Received:</span>
                <span>{{ $currency }}{{ number_format($sale->received_amount ?? $sale->paid_amount, 2) }}</span>
            </div>
            <div class="total-row">
                <span>Change:</span>
                <span>{{ $currency }}{{ number_format($sale->change_amount, 2) }}</span>
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank You!</strong></p>
            <p>Please Visit Again</p>
            <p style="margin-top: 10px; font-size: 10px;">{{ $sale->created_at->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            // Give a small delay for content to render
            setTimeout(function() {
                // window.print();
            }, 500);
        };
    </script>
</body>

</html>
