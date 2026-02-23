<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Grostore POS</title>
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
                <a href="{{ route('admin.products.index') }}" class="sidebar-nav-item active">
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

    @include('partials.admin-header', ['pageTitle' => 'Edit Product'])

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="mt-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
                        <li class="breadcrumb-item active">Edit Product</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Edit Product</h5>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="item_code" class="form-label">Item Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="item_code" name="item_code" value="{{ old('item_code', $product->item_code) }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="image" class="form-label">Product Image</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                    <small class="text-muted">Recommended: 150x150px</small>
                                    @if($product->image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="Current Image" style="max-width: 150px; max-height: 150px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                                            <p class="text-muted small">Current image</p>
                                        </div>
                                    @endif
                                    <div class="mt-2" id="imagePreview"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="icon" class="form-label">Icon (Emoji) - Fallback if no image</label>
                                    <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $product->icon) }}" placeholder="e.g., 🍫, 🍓, 🥛">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="old_price" class="form-label">Old Price</label>
                                    <input type="number" step="0.01" class="form-control" id="old_price" name="old_price" value="{{ old('old_price', $product->old_price) }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="gst_rate" class="form-label">GST Rate (%) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" id="gst_rate" name="gst_rate" value="{{ old('gst_rate', $product->gst_rate) }}" required>
                                    <small class="text-muted">e.g., 5, 12, 18, 28</small>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity', $product->quantity) }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="alert_quantity" class="form-label">Alert Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="alert_quantity" name="alert_quantity" value="{{ old('alert_quantity', $product->alert_quantity) }}" required>
                                    <small class="text-muted">Alert when stock reaches this level</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label d-block">Status</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                            </div>
                            <!-- Product Variations Section -->
                            <div class="card mb-3">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">Product Variations (Optional)</h6>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="addVariation()">
                                        <i class="bi bi-plus-circle me-1"></i>Add Variation
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="variationsContainer">
                                        @if($product->variations && $product->variations->count() > 0)
                                            @foreach($product->variations as $index => $variation)
                                            <div class="variation-item border rounded p-3 mb-3" data-index="{{ $index }}">
                                                <input type="hidden" name="variations[{{ $index }}][id]" value="{{ $variation->id }}">
                                                <input type="hidden" name="variations[{{ $index }}][_delete]" value="0" class="delete-flag">
                                                
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="mb-0">Variation {{ $index + 1 }}</h6>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="removeVariation(this)">
                                                        <i class="bi bi-trash"></i> Remove
                                                    </button>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-4 mb-2">
                                                        <label class="form-label">Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control form-control-sm" 
                                                               name="variations[{{ $index }}][name]" 
                                                               value="{{ old('variations.' . $index . '.name', $variation->name) }}" 
                                                               placeholder="e.g., 500g, 1kg, 1 Piece" required>
                                                    </div>

                                                    <div class="col-md-4 mb-2">
                                                        <label class="form-label">Unit Type <span class="text-danger">*</span></label>
                                                        <select class="form-select form-select-sm" 
                                                                name="variations[{{ $index }}][unit_type]" required>
                                                            <option value="weight" {{ old('variations.' . $index . '.unit_type', $variation->unit_type) == 'weight' ? 'selected' : '' }}>Weight</option>
                                                            <option value="piece" {{ old('variations.' . $index . '.unit_type', $variation->unit_type) == 'piece' ? 'selected' : '' }}>Piece</option>
                                                            <option value="volume" {{ old('variations.' . $index . '.unit_type', $variation->unit_type) == 'volume' ? 'selected' : '' }}>Volume</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-2 mb-2">
                                                        <label class="form-label">Unit Value <span class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" class="form-control form-control-sm" 
                                                               name="variations[{{ $index }}][unit_value]" 
                                                               value="{{ old('variations.' . $index . '.unit_value', $variation->unit_value) }}" 
                                                               placeholder="500" required>
                                                    </div>

                                                    <div class="col-md-2 mb-2">
                                                        <label class="form-label">Unit <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control form-control-sm" 
                                                               name="variations[{{ $index }}][unit]" 
                                                               value="{{ old('variations.' . $index . '.unit', $variation->unit) }}" 
                                                               placeholder="g, kg, pc" required>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-3 mb-2">
                                                        <label class="form-label">Price <span class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" class="form-control form-control-sm" 
                                                               name="variations[{{ $index }}][price]" 
                                                               value="{{ old('variations.' . $index . '.price', $variation->price) }}" 
                                                               placeholder="0.00" required>
                                                    </div>

                                                    <div class="col-md-2 mb-2">
                                                        <label class="form-label">Old Price</label>
                                                        <input type="number" step="0.01" class="form-control form-control-sm" 
                                                               name="variations[{{ $index }}][old_price]" 
                                                               value="{{ old('variations.' . $index . '.old_price', $variation->old_price) }}" 
                                                               placeholder="0.00">
                                                    </div>

                                                    <div class="col-md-2 mb-2">
                                                        <label class="form-label">GST Rate (%) <span class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" class="form-control form-control-sm" 
                                                               name="variations[{{ $index }}][gst_rate]" 
                                                               value="{{ old('variations.' . $index . '.gst_rate', $variation->gst_rate) }}" 
                                                               placeholder="0" required>
                                                    </div>

                                                    <div class="col-md-2 mb-2">
                                                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                                        <input type="number" class="form-control form-control-sm" 
                                                               name="variations[{{ $index }}][quantity]" 
                                                               value="{{ old('variations.' . $index . '.quantity', $variation->quantity) }}" 
                                                               placeholder="0" required>
                                                    </div>

                                                    <div class="col-md-3 mb-2">
                                                        <label class="form-label d-block">Options</label>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="variations[{{ $index }}][is_default]" 
                                                                   value="1" 
                                                                   {{ old('variations.' . $index . '.is_default', $variation->is_default) ? 'checked' : '' }}>
                                                            <label class="form-check-label small">Default</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="variations[{{ $index }}][is_active]" 
                                                                   value="1" 
                                                                   {{ old('variations.' . $index . '.is_active', $variation->is_active) ? 'checked' : '' }}>
                                                            <label class="form-check-label small">Active</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="small text-muted">
                                                    <strong>SKU:</strong> {{ $variation->sku }}
                                                </div>
                                            </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted text-center mb-0">No variations added yet. Click "Add Variation" to create variations for this product.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i>Update Product
                                </button>
                                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variation management
        let variationIndex = {{ $product->variations->count() }};

        function addVariation() {
            const container = document.getElementById('variationsContainer');
            
            // Remove "no variations" message if it exists
            const noVariationsMsg = container.querySelector('.text-muted.text-center');
            if (noVariationsMsg) {
                noVariationsMsg.remove();
            }

            const variationHTML = `
                <div class="variation-item border rounded p-3 mb-3" data-index="${variationIndex}">
                    <input type="hidden" name="variations[${variationIndex}][_delete]" value="0" class="delete-flag">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Variation ${variationIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeVariation(this)">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="variations[${variationIndex}][name]" 
                                   placeholder="e.g., 500g, 1kg, 1 Piece" required>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="form-label">Unit Type <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" 
                                    name="variations[${variationIndex}][unit_type]" required>
                                <option value="weight">Weight</option>
                                <option value="piece">Piece</option>
                                <option value="volume">Volume</option>
                            </select>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="form-label">Unit Value <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                   name="variations[${variationIndex}][unit_value]" 
                                   placeholder="500" required>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="form-label">Unit <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="variations[${variationIndex}][unit]" 
                                   placeholder="g, kg, pc" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="form-label">Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                   name="variations[${variationIndex}][price]" 
                                   placeholder="0.00" required>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="form-label">Old Price</label>
                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                   name="variations[${variationIndex}][old_price]" 
                                   placeholder="0.00">
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="form-label">GST Rate (%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control form-control-sm" 
                                   name="variations[${variationIndex}][gst_rate]" 
                                   value="0" required>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-sm" 
                                   name="variations[${variationIndex}][quantity]" 
                                   placeholder="0" required>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="form-label d-block">Options</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" 
                                       name="variations[${variationIndex}][is_default]" 
                                       value="1">
                                <label class="form-check-label small">Default</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" 
                                       name="variations[${variationIndex}][is_active]" 
                                       value="1" checked>
                                <label class="form-check-label small">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', variationHTML);
            variationIndex++;
        }

        function removeVariation(button) {
            const variationItem = button.closest('.variation-item');
            const deleteFlag = variationItem.querySelector('.delete-flag');
            
            if (deleteFlag && variationItem.querySelector('input[name*="[id]"]')) {
                // Existing variation - mark for deletion
                deleteFlag.value = '1';
                variationItem.style.display = 'none';
            } else {
                // New variation - just remove from DOM
                variationItem.remove();
            }

            // Show "no variations" message if container is empty
            const container = document.getElementById('variationsContainer');
            if (container.querySelectorAll('.variation-item:not([style*="display: none"])').length === 0) {
                container.innerHTML = '<p class="text-muted text-center mb-0">No variations added yet. Click "Add Variation" to create variations for this product.</p>';
            }
        }

        // Image preview function
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="max-width: 150px; max-height: 150px; border: 1px solid #ddd; padding: 5px; border-radius: 4px;"><p class="text-muted small mt-1">New image preview</p>';
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }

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
