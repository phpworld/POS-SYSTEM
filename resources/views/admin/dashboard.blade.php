<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Grostore POS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="bg-light">
    <!-- Sidebar -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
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
                <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-item active">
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
                <a href="{{ route('admin.reports.sales') }}" class="sidebar-nav-item">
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

    @include('partials.admin-header', ['pageTitle' => 'Admin Dashboard'])

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary w-100 py-3">
                                    <i class="bi bi-plus-circle fs-4"></i>
                                    <div class="mt-2">Add Product</div>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-success w-100 py-3">
                                    <i class="bi bi-grid-3x3-gap fs-4"></i>
                                    <div class="mt-2">Add Category</div>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.cashiers.create') }}" class="btn btn-outline-info w-100 py-3">
                                    <i class="bi bi-person-plus fs-4"></i>
                                    <div class="mt-2">Add Cashier</div>
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('pos.dashboard') }}" class="btn btn-outline-warning w-100 py-3">
                                    <i class="bi bi-cart fs-4"></i>
                                    <div class="mt-2">Go to POS</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Products</h6>
                                <h3 class="mb-0 fw-bold">{{ $totalProducts }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="bi bi-box-seam fs-2 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Sales</h6>
                                <h3 class="mb-0 fw-bold">₹{{ number_format($totalSales, 2) }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="bi bi-currency-rupee fs-2 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Today's Sales</h6>
                                <h3 class="mb-0 fw-bold">₹{{ number_format($todaySales, 2) }}</h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="bi bi-calendar-check fs-2 text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Cashiers</h6>
                                <h3 class="mb-0 fw-bold">{{ $totalCashiers }}</h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="bi bi-people fs-2 text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Alert -->
        @if($lowStockProducts > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>
                        <strong>Low Stock Alert!</strong> {{ $lowStockProducts }} product(s) are running low on stock.
                        <a href="{{ route('admin.products.index') }}" class="alert-link">View Products</a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Charts Section -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Sales Trend (Last 7 Days)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="salesTrendChart" height="80"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Top Categories</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="categorySalesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Sales -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Sales</h5>
                            <a href="{{ route('admin.reports.sales') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>View All
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Cashier</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentSales as $sale)
                                    <tr>
                                        <td><strong>{{ $sale->invoice_number }}</strong></td>
                                        <td>{{ $sale->cashier->name }}</td>
                                        <td>{{ $sale->items->count() }} items</td>
                                        <td><strong class="text-success">₹{{ number_format($sale->total, 2) }}</strong></td>
                                        <td>
                                            <span class="badge bg-{{ $sale->payment_method == 'cash' ? 'success' : ($sale->payment_method == 'card' ? 'primary' : 'info') }}">
                                                {{ ucfirst($sale->payment_method) }}
                                            </span>
                                        </td>
                                        <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No sales recorded yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Selling Products -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Top Selling Products</h5>
                    </div>
                    <div class="card-body">
                        @forelse($topProducts as $product)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="me-3" style="font-size: 2rem;">{{ $product->icon ?? '📦' }}</div>
                                <div>
                                    <h6 class="mb-0">{{ Str::limit($product->name, 25) }}</h6>
                                    <small class="text-muted">₹{{ number_format($product->price, 2) }}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary">{{ $product->total_sold ?? 0 }} sold</span>
                            </div>
                        </div>
                        @empty
                        <p class="text-center text-muted">No sales data available</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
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

        // Sales Trend Chart
        const salesTrendCtx = document.getElementById('salesTrendChart').getContext('2d');
        new Chart(salesTrendCtx, {
            type: 'line',
            data: {
                labels: @json($trendDates),
                datasets: [{
                    label: 'Sales (₹)',
                    data: @json($trendAmounts),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 6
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

        // Category Sales Chart
        const categorySalesCtx = document.getElementById('categorySalesChart').getContext('2d');
        new Chart(categorySalesCtx, {
            type: 'doughnut',
            data: {
                labels: @json($categorySales->pluck('name')),
                datasets: [{
                    data: @json($categorySales->pluck('total_sales')),
                    backgroundColor: [
                        '#28a745',
                        '#007bff',
                        '#ffc107',
                        '#dc3545',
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
                            padding: 10,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ₹' + context.parsed.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
