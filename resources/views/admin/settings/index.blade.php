<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Settings - Grostore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        .settings-card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
        }
        .settings-card .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }
        .logo-preview {
            max-width: 200px;
            max-height: 200px;
            border: 2px dashed #ddd;
            padding: 10px;
            border-radius: 8px;
        }
        .logo-preview img {
            max-width: 100%;
            max-height: 180px;
        }
    </style>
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
                <a href="{{ route('admin.reports.sales') }}" class="sidebar-nav-item">
                    <i class="bi bi-graph-up"></i>
                    <span>Sales Reports</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-item active">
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

    @include('partials.admin-header', ['pageTitle' => 'POS Settings'])

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid py-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Store Information Card -->
                <div class="card settings-card">
                    <div class="card-header">
                        <i class="bi bi-shop me-2"></i>Store Information
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="store_name" class="form-label">Store Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="store_name" name="store_name" 
                                    value="{{ old('store_name', $settings->store_name) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="store_phone" class="form-label">Store Phone</label>
                                <input type="text" class="form-control" id="store_phone" name="store_phone" 
                                    value="{{ old('store_phone', $settings->store_phone) }}" placeholder="+91 1234567890">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="store_email" class="form-label">Store Email</label>
                                <input type="email" class="form-control" id="store_email" name="store_email" 
                                    value="{{ old('store_email', $settings->store_email) }}" placeholder="store@example.com">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="gst_number" class="form-label">GST Number</label>
                                <input type="text" class="form-control" id="gst_number" name="gst_number" 
                                    value="{{ old('gst_number', $settings->gst_number) }}" placeholder="22AAAAA0000A1Z5">
                            </div>

                            <div class="col-12 mb-3">
                                <label for="store_address" class="form-label">Store Address</label>
                                <textarea class="form-control" id="store_address" name="store_address" rows="3" 
                                    placeholder="Enter complete store address">{{ old('store_address', $settings->store_address) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Store Logo Card -->
                <div class="card settings-card">
                    <div class="card-header">
                        <i class="bi bi-image me-2"></i>Store Logo
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="store_logo" class="form-label">Upload Logo</label>
                                <input type="file" class="form-control" id="store_logo" name="store_logo" 
                                    accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewLogo(event)">
                                <small class="text-muted">Max size: 2MB. Formats: JPG, PNG, GIF</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Current Logo</label>
                                <div class="logo-preview" id="logoPreview">
                                    @if($settings->store_logo)
                                        <img src="{{ asset('storage/' . $settings->store_logo) }}" alt="Store Logo">
                                    @else
                                        <div class="text-center text-muted py-5">
                                            <i class="bi bi-image fs-1"></i>
                                            <p class="mb-0">No logo uploaded</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Currency & Tax Settings Card -->
                <div class="card settings-card">
                    <div class="card-header">
                        <i class="bi bi-currency-exchange me-2"></i>Currency & Tax Settings
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="currency" class="form-label">Currency Symbol <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="currency" name="currency" 
                                    value="{{ old('currency', $settings->currency) }}" required placeholder="₹">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="currency_code" class="form-label">Currency Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="currency_code" name="currency_code" 
                                    value="{{ old('currency_code', $settings->currency_code) }}" required placeholder="INR">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="tax_percentage" class="form-label">Tax Percentage (%)</label>
                                <input type="number" class="form-control" id="tax_percentage" name="tax_percentage" 
                                    value="{{ old('tax_percentage', $settings->tax_percentage) }}" min="0" max="100" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Invoice Settings Card -->
                <div class="card settings-card">
                    <div class="card-header">
                        <i class="bi bi-receipt me-2"></i>Invoice Settings
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Default Invoice Format <span class="text-danger">*</span></label>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-check p-3 border rounded {{ old('invoice_format', $settings->invoice_format) == 'thermal' ? 'border-primary bg-light' : '' }}">
                                            <input class="form-check-input" type="radio" name="invoice_format" 
                                                id="format_thermal" value="thermal" 
                                                {{ old('invoice_format', $settings->invoice_format) == 'thermal' ? 'checked' : '' }}>
                                            <label class="form-check-label w-100" for="format_thermal">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-printer fs-2 me-3 text-primary"></i>
                                                    <div>
                                                        <strong>Thermal Printer (80mm)</strong>
                                                        <p class="mb-0 small text-muted">Ideal for small receipt printers</p>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check p-3 border rounded {{ old('invoice_format', $settings->invoice_format) == 'a4' ? 'border-primary bg-light' : '' }}">
                                            <input class="form-check-input" type="radio" name="invoice_format" 
                                                id="format_a4" value="a4" 
                                                {{ old('invoice_format', $settings->invoice_format) == 'a4' ? 'checked' : '' }}>
                                            <label class="form-check-label w-100" for="format_a4">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-file-earmark-text fs-2 me-3 text-success"></i>
                                                    <div>
                                                        <strong>A4 Size</strong>
                                                        <p class="mb-0 small text-muted">Professional invoice format</p>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-save me-2"></i>Save Settings
                    </button>
                </div>
            </form>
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

        // Logo preview
        function previewLogo(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('logoPreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Logo Preview">';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
