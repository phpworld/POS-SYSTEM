<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $sale->invoice_number }} - Grostore POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="bg-light">
    @php
        $currency = $settings->currency ?? '₹';
    @endphp
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Left Sidebar Menu -->
    <div class="sidebar-menu" id="sidebarMenu">
        <div class="sidebar-header">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="logo-icon me-2">🛒</div>
                    <h5 class="mb-0 fw-bold">Menu</h5>
                </div>
                <button class="btn btn-link text-dark p-0" id="sidebarClose">
                    <i class="bi bi-x-lg fs-4"></i>
                </button>
            </div>
        </div>
        <div class="sidebar-body">
            <nav class="sidebar-nav">
                <a href="{{ route('pos.dashboard') }}" class="sidebar-nav-item">
                    <i class="bi bi-house-door"></i>
                    <span>POS Dashboard</span>
                </a>
                <a href="{{ route('pos.my-sales') }}" class="sidebar-nav-item active">
                    <i class="bi bi-receipt"></i>
                    <span>My Sales</span>
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-item">
                        <i class="bi bi-speedometer2"></i>
                        <span>Admin Dashboard</span>
                    </a>
                @endif
                <hr class="my-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-nav-item text-danger border-0 bg-transparent w-100 text-start">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </div>
    </div>

    @include('partials.pos-header', ['pageTitle' => 'Invoice Details'])

    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Choose Print Format</h5>
                            <div class="btn-group">
                                <a href="{{ route('pos.invoice.print', [$sale, 'thermal']) }}" target="_blank" class="btn btn-success">
                                    <i class="bi bi-printer me-2"></i>Thermal Printer (80mm)
                                </a>
                                <a href="{{ route('pos.invoice.print', [$sale, 'a4']) }}" target="_blank" class="btn btn-info">
                                    <i class="bi bi-file-earmark-pdf me-2"></i>A4 Size
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <!-- Invoice Header -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    @if($settings && $settings->store_logo)
                                        <img src="{{ asset('storage/' . $settings->store_logo) }}" alt="Logo" style="max-height: 60px; margin-right: 10px;">
                                    @else
                                        <span style="font-size: 2rem; margin-right: 10px;">🛒</span>
                                    @endif
                                    <h2 class="text-primary mb-0">{{ strtoupper($settings->store_name ?? 'GROSTORE') }}</h2>
                                </div>
                                <p class="mb-1"><strong>Point of Sale System</strong></p>
                                @if($settings && $settings->store_address)
                                    <p class="mb-1 small text-muted">{{ $settings->store_address }}</p>
                                @endif
                                @if($settings && $settings->store_phone)
                                    <p class="mb-1 small text-muted">Phone: {{ $settings->store_phone }}</p>
                                @endif
                                @if($settings && $settings->gst_number)
                                    <p class="mb-1 small text-muted">GST: {{ $settings->gst_number }}</p>
                                @endif
                                <p class="mb-0 text-muted mt-2">Invoice #: <strong class="text-dark">{{ $sale->invoice_number }}</strong></p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="mb-1"><strong>Date:</strong> {{ $sale->created_at->format('M d, Y') }}</p>
                                <p class="mb-1"><strong>Time:</strong> {{ $sale->created_at->format('H:i:s') }}</p>
                                <p class="mb-1"><strong>Cashier:</strong> {{ $sale->cashier->name }}</p>
                                <p class="mb-0">
                                    <strong>Payment:</strong> 
                                    <span class="badge bg-{{ $sale->payment_method == 'cash' ? 'success' : ($sale->payment_method == 'card' ? 'primary' : 'info') }}">
                                        {{ strtoupper($sale->payment_method) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <hr>

                        <!-- Items Table -->
                        <div class="mb-4">
                            <h5 class="mb-3">Items Purchased</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Product</th>
                                            <th>Code</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Price</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sale->items as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $item->product->name }}</strong>
                                                @if($item->variation_name)
                                                    <br><span class="badge bg-success">{{ $item->variation_name }}</span>
                                                @endif
                                                @if($item->gst_rate > 0)
                                                    <br><small class="text-muted">GST {{ number_format($item->gst_rate, 2) }}%: {{ $currency }}{{ number_format($item->gst_amount, 2) }}</small>
                                                @endif
                                            </td>
                                            <td><span class="text-muted">{{ $item->product->item_code }}</span></td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-end">{{ $currency }}{{ number_format($item->price, 2) }}</td>
                                            <td class="text-end"><strong>{{ $currency }}{{ number_format($item->subtotal, 2) }}</strong></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <!-- Totals -->
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="text-end"><strong>Subtotal:</strong></td>
                                        <td class="text-end">{{ $currency }}{{ number_format($sale->subtotal, 2) }}</td>
                                    </tr>
                                    @if($sale->tax_amount > 0)
                                    <tr>
                                        <td class="text-end"><strong>Tax (GST):</strong></td>
                                        <td class="text-end">{{ $currency }}{{ number_format($sale->tax_amount, 2) }}</td>
                                    </tr>
                                    @endif
                                    @if($sale->discount > 0)
                                    <tr>
                                        <td class="text-end"><strong>Discount:</strong></td>
                                        <td class="text-end text-danger">-{{ $currency }}{{ number_format($sale->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr class="border-top">
                                        <td class="text-end"><h5 class="mb-0"><strong>Total:</strong></h5></td>
                                        <td class="text-end"><h5 class="mb-0 text-success"><strong>{{ $currency }}{{ number_format($sale->total, 2) }}</strong></h5></td>
                                    </tr>
                                </table>

                                @if($sale->payment_method == 'cash')
                                <table class="table table-sm table-borderless mb-0 mt-3 bg-light p-3 rounded">
                                    <tr>
                                        <td class="text-end">Amount Received:</td>
                                        <td class="text-end"><strong>{{ $currency }}{{ number_format($sale->received_amount ?? $sale->paid_amount, 2) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-end">Change Given:</td>
                                        <td class="text-end"><strong>{{ $currency }}{{ number_format($sale->change_amount, 2) }}</strong></td>
                                    </tr>
                                </table>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="text-center text-muted">
                            <p class="mb-1"><strong>Thank you for shopping with us!</strong></p>
                            <p class="mb-0 small">Please visit again</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebarMenu').classList.add('active');
            document.getElementById('sidebarOverlay').classList.add('active');
        });

        document.getElementById('sidebarClose').addEventListener('click', function() {
            document.getElementById('sidebarMenu').classList.remove('active');
            document.getElementById('sidebarOverlay').classList.remove('active');
        });

        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            document.getElementById('sidebarMenu').classList.remove('active');
            this.classList.remove('active');
        });
    </script>
</body>

</html>
