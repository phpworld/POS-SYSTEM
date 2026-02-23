<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Details - Grostore POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-light">
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Left Sidebar Menu -->
    <div class="sidebar-menu" id="sidebarMenu">
        <div class="sidebar-header">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="logo-icon me-2">🛒</div>
                    <h5 class="mb-0 fw-bold">Admin Menu</h5>
                </div>
                <button class="btn btn-link text-dark p-0" id="sidebarClose">
                    <i class="bi bi-x-lg fs-4"></i>
                </button>
            </div>
        </div>
        <div class="sidebar-body">
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-item">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="sidebar-nav-item">
                    <i class="bi bi-box-seam"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="sidebar-nav-item">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.cashiers.index') }}" class="sidebar-nav-item">
                    <i class="bi bi-people"></i>
                    <span>Cashiers</span>
                </a>
                <a href="{{ route('admin.reports.sales') }}" class="sidebar-nav-item active">
                    <i class="bi bi-graph-up"></i>
                    <span>Sales Reports</span>
                </a>                <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-item">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>                <hr class="my-3">
                <a href="{{ route('pos.dashboard') }}" class="sidebar-nav-item">
                    <i class="bi bi-cart"></i>
                    <span>POS Dashboard</span>
                </a>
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

    @include('partials.admin-header', ['pageTitle' => 'Sale Details'])

    <div class="container-fluid">
        <div class="row no-print">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="mt-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.reports.sales') }}">Sales Reports</a></li>
                        <li class="breadcrumb-item active">Invoice {{ $sale->invoice_number }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Sale Invoice</h5>
                        <button onclick="window.print()" class="btn btn-success no-print">
                            <i class="bi bi-printer me-1"></i>Print Invoice
                        </button>
                    </div>
                    <div class="card-body">
                        <!-- Invoice Header -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h3 class="text-primary">GROSTORE</h3>
                                <p class="mb-0">Point of Sale System</p>
                                <p class="mb-0">Invoice #: <strong>{{ $sale->invoice_number }}</strong></p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="mb-1"><strong>Date:</strong> {{ $sale->created_at->format('M d, Y H:i') }}</p>
                                <p class="mb-1"><strong>Cashier:</strong> {{ $sale->cashier->name }}</p>
                                <p class="mb-0">
                                    <strong>Payment:</strong> 
                                    <span class="badge bg-{{ $sale->payment_method == 'cash' ? 'success' : ($sale->payment_method == 'card' ? 'primary' : 'info') }}">
                                        {{ ucfirst($sale->payment_method) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <hr>

                        <!-- Items Table -->
                        <div class="table-responsive mb-4">
                            <table class="table">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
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
                                                <span class="badge bg-success ms-1">{{ $item->variation_name }}</span>
                                            @endif
                                            <small class="text-muted d-block">{{ $item->product->item_code }}</small>
                                            @if($item->gst_rate > 0)
                                                <small class="text-muted d-block">GST {{ number_format($item->gst_rate, 2) }}%: ₹{{ number_format($item->gst_amount, 2) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">₹{{ number_format($item->price, 2) }}</td>
                                        <td class="text-end">₹{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals -->
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Subtotal:</strong></td>
                                        <td class="text-end">₹{{ number_format($sale->subtotal, 2) }}</td>
                                    </tr>
                                    @if($sale->tax_amount > 0)
                                    <tr>
                                        <td><strong>Tax (GST):</strong></td>
                                        <td class="text-end">₹{{ number_format($sale->tax_amount, 2) }}</td>
                                    </tr>
                                    @endif
                                    @if($sale->discount > 0)
                                    <tr>
                                        <td><strong>Discount:</strong></td>
                                        <td class="text-end">-₹{{ number_format($sale->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr class="border-top">
                                        <td><h5 class="mb-0"><strong>Total:</strong></h5></td>
                                        <td class="text-end"><h5 class="mb-0 text-success"><strong>₹{{ number_format($sale->total, 2) }}</strong></h5></td>
                                    </tr>
                                </table>

                                @if($sale->payment_method == 'cash')
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td>Received:</td>
                                        <td class="text-end">₹{{ number_format($sale->received_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Change:</td>
                                        <td class="text-end">₹{{ number_format($sale->change_amount, 2) }}</td>
                                    </tr>
                                </table>
                                @endif
                            </div>
                        </div>

                        <hr>

                        <div class="text-center text-muted mt-4">
                            <p class="mb-0">Thank you for shopping with us!</p>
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
