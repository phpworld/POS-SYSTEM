<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Sales - Grostore POS</title>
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

    @include('partials.pos-header', ['pageTitle' => 'My Sales Report'])

    <div class="container-fluid">
        <!-- Filter Tabs -->
        <div class="row mb-3">
            <div class="col-12">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {{ (!request('filter') || request('filter') == 'all') ? 'active' : '' }}" 
                           href="{{ route('pos.my-sales', ['filter' => 'all']) }}">
                            <i class="bi bi-calendar3"></i> All Time
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('filter') == 'daily' ? 'active' : '' }}" 
                           href="{{ route('pos.my-sales', ['filter' => 'daily']) }}">
                            <i class="bi bi-calendar-day"></i> Daily
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('filter') == 'weekly' ? 'active' : '' }}" 
                           href="{{ route('pos.my-sales', ['filter' => 'weekly']) }}">
                            <i class="bi bi-calendar-week"></i> Weekly
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('filter') == 'monthly' ? 'active' : '' }}" 
                           href="{{ route('pos.my-sales', ['filter' => 'monthly']) }}">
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

        <!-- Daily Sales Chart -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            Sales Performance 
                            @if($filter == 'daily')
                                (Today)
                            @elseif($filter == 'weekly')
                                (This Week)
                            @elseif($filter == 'monthly')
                                (This Month)
                            @else
                                (Last 7 Days)
                            @endif
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="dailySalesChart" height="80"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales List -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">All Sales</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Date & Time</th>
                                        @if(auth()->user()->role === 'admin')
                                        <th>Cashier</th>
                                        @endif
                                        <th>Items</th>
                                        <th>Payment</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sales as $sale)
                                    <tr>
                                        <td><strong>{{ $sale->invoice_number }}</strong></td>
                                        <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                                        @if(auth()->user()->role === 'admin')
                                        <td>{{ $sale->cashier->name }}</td>
                                        @endif
                                        <td>{{ $sale->items->count() }} items</td>
                                        <td>
                                            <span class="badge bg-{{ $sale->payment_method == 'cash' ? 'success' : ($sale->payment_method == 'card' ? 'primary' : 'info') }}">
                                                {{ ucfirst($sale->payment_method) }}
                                            </span>
                                        </td>
                                        <td class="text-end"><strong class="text-success">₹{{ number_format($sale->total, 2) }}</strong></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('pos.invoice.view', $sale) }}" class="btn btn-outline-primary" title="View Invoice">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('pos.invoice.print', [$sale, 'thermal']) }}" class="btn btn-outline-success" target="_blank" title="Print Thermal">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                                <a href="{{ route('pos.invoice.print', [$sale, 'a4']) }}" class="btn btn-outline-info" target="_blank" title="Print A4">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? '7' : '6' }}" class="text-center text-muted py-4">
                                            No sales found
                                        </td>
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

        // Daily Sales Chart
        const dailySalesCtx = document.getElementById('dailySalesChart').getContext('2d');
        new Chart(dailySalesCtx, {
            type: 'line',
            data: {
                labels: @json($dailyLabels),
                datasets: [{
                    label: 'Sales Amount (₹)',
                    data: @json($dailyAmounts),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y',
                }, {
                    label: 'Transactions',
                    data: @json($dailyCounts),
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        grid: {
                            drawOnChartArea: false,
                        },
                    },
                }
            }
        });
    </script>
</body>

</html>
