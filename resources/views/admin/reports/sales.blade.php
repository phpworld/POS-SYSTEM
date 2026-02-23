<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports - Grostore POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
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
                </a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-item">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
                <hr class="my-3">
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

    @include('partials.admin-header', ['pageTitle' => 'Sales Reports'])

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="mt-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Sales Reports</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="row mb-3">
            <div class="col-12">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {{ (!request('filter') || request('filter') == 'all') ? 'active' : '' }}" 
                           href="{{ route('admin.reports.sales', ['filter' => 'all']) }}">
                            <i class="bi bi-calendar3"></i> All Time
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('filter') == 'daily' ? 'active' : '' }}" 
                           href="{{ route('admin.reports.sales', ['filter' => 'daily']) }}">
                            <i class="bi bi-calendar-day"></i> Daily
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('filter') == 'weekly' ? 'active' : '' }}" 
                           href="{{ route('admin.reports.sales', ['filter' => 'weekly']) }}">
                            <i class="bi bi-calendar-week"></i> Weekly
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('filter') == 'monthly' ? 'active' : '' }}" 
                           href="{{ route('admin.reports.sales', ['filter' => 'monthly']) }}">
                            <i class="bi bi-calendar-month"></i> Monthly
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Sales</h6>
                                <h3 class="mb-0 fw-bold text-success">₹{{ number_format($totalSales, 2) }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="bi bi-currency-rupee fs-2 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Transactions</h6>
                                <h3 class="mb-0 fw-bold text-primary">{{ $totalTransactions }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="bi bi-receipt-cutoff fs-2 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            Sales Trend
                            @if($filter == 'daily')
                                (Today - Hourly)
                            @elseif($filter == 'weekly')
                                (This Week - Daily)
                            @elseif($filter == 'monthly')
                                (This Month - Weekly)
                            @else
                                (Last 6 Months)
                            @endif
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlySalesChart" height="80"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Payment Methods</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="paymentMethodsChart"></canvas>
                        <div class="mt-3">
                            @foreach($paymentMethods as $method)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-capitalize">{{ $method->payment_method }}:</span>
                                <strong>{{ $method->count }} (₹{{ number_format($method->total, 2) }})</strong>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">All Sales</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Date</th>
                                        <th>Cashier</th>
                                        <th>Items</th>
                                        <th>Payment</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sales as $sale)
                                    <tr>
                                        <td><strong>{{ $sale->invoice_number }}</strong></td>
                                        <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                                        <td>{{ $sale->cashier->name }}</td>
                                        <td>{{ $sale->items->count() }} items</td>
                                        <td>
                                            <span class="badge bg-{{ $sale->payment_method == 'cash' ? 'success' : ($sale->payment_method == 'card' ? 'primary' : 'info') }}">
                                                {{ ucfirst($sale->payment_method) }}
                                            </span>
                                        </td>
                                        <td><strong class="text-success">₹{{ number_format($sale->total, 2) }}</strong></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewSale({{ $sale->id }})">
                                                <i class="bi bi-eye"></i> View
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No sales found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $sales->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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

        function viewSale(saleId) {
            window.location.href = `/admin/reports/sales/${saleId}`;
        }

        // Monthly Sales Chart
        const monthlySalesCtx = document.getElementById('monthlySalesChart').getContext('2d');
        new Chart(monthlySalesCtx, {
            type: 'bar',
            data: {
                labels: @json($monthLabels),
                datasets: [{
                    label: 'Sales (₹)',
                    data: @json($monthAmounts),
                    backgroundColor: 'rgba(40, 167, 69, 0.8)',
                    borderColor: '#28a745',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Payment Methods Chart
        const paymentMethodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
        const paymentMethods = @json($paymentMethods);
        new Chart(paymentMethodsCtx, {
            type: 'pie',
            data: {
                labels: paymentMethods.map(m => m.payment_method.toUpperCase()),
                datasets: [{
                    data: paymentMethods.map(m => m.count),
                    backgroundColor: [
                        '#28a745',
                        '#007bff',
                        '#17a2b8'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 10
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
