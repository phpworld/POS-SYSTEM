<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grostore - POS Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        #barcodeScannerModal .modal-body {
            padding: 0;
        }
        #reader {
            width: 100%;
            border: none;
        }
        #reader video {
            width: 100%;
            border-radius: 8px;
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
                    <h5 class="mb-0 fw-bold">Menu</h5>
                </div>
                <button class="btn btn-link text-dark p-0" id="sidebarClose">
                    <i class="bi bi-x-lg fs-4"></i>
                </button>
            </div>
        </div>
        <div class="sidebar-body">
            <nav class="sidebar-nav">
                <a href="{{ route('pos.dashboard') }}" class="sidebar-nav-item  active">
                    <i class="bi bi-house-door"></i>
                    <span>POS Dashboard</span>
                </a>
                <a href="{{ route('pos.my-sales') }}" class="sidebar-nav-item">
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

    @include('partials.pos-header', ['searchBar' => true])

    <!-- Main Content -->
    <div class="container-fluid mt-3">
        <div class="row">
            <!-- Left Sidebar - Categories & Products -->
            <div class="col-md-7 col-lg-8">
                <!-- Category Tabs -->
                <div class="bg-white rounded-3 p-2 p-md-3 mb-3 shadow-sm">
                    <ul class="nav nav-pills mb-3" id="categoryTabs">
                        <li class="nav-item w-100">
                            <button class="nav-link active w-100 w-md-auto" data-bs-toggle="pill" data-bs-target="#categories">
                                <i class="bi bi-grid-3x3-gap me-2"></i>Categories
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="categoryTabContent">
                        <div class="tab-pane fade show active" id="categories">
                            <div class="position-relative">
                                <!-- Category Swiper -->
                                <div class="swiper categorySwiper">
                                    <div class="swiper-wrapper">
                                        <!-- All Products Category -->
                                        <div class="swiper-slide">
                                            <div class="category-card text-center p-3 rounded-3 cursor-pointer bg-light-pink active" 
                                                 data-category-id="all">
                                                <div class="category-icon mb-2">🛒</div>
                                                <h6 class="mb-1 small">All Products</h6>
                                            </div>
                                        </div>
                                        @foreach($categories as $category)
                                        <div class="swiper-slide">
                                            <div class="category-card text-center p-3 rounded-3 cursor-pointer bg-light-pink" 
                                                 data-category-id="{{ $category->id }}">
                                                <div class="category-icon mb-2">{{ $category->icon }}</div>
                                                <h6 class="mb-1 small">{{ $category->name }}</h6>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Section -->
                <div class="bg-white rounded-3 p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            Available Products 
                            <span class="badge bg-success" id="productCount">{{ $products->count() }}</span>
                        </h5>
                        <div class="d-flex align-items-center">
                            <div class="input-group input-group-sm me-2" style="width: 200px;">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Search" id="productSearch">
                            </div>
                        </div>
                    </div>

                    <!-- Product Grid -->
                    <div class="row g-3" id="productGrid">
                        @foreach($products as $product)
                        <div class="col-6 col-md-4 col-lg-3 product-item" data-category-id="{{ $product->category_id }}">
                            <div class="product-card cursor-pointer" data-product-id="{{ $product->id }}">
                                <div class="d-flex mb-2">
                                    <div class="product-image me-2">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                        @else
                                            <span style="font-size: 2.5rem;">{{ $product->icon ?? '📦' }}</span>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="product-name small mb-1">{{ Str::limit($product->name, 30) }}</h6>
                                    </div>
                                </div>
                                <div class="product-price">
                                    @if($product->old_price > $product->price)
                                    <span class="text-muted text-decoration-line-through me-2 small">₹{{ number_format($product->old_price, 2) }}</span>
                                    @endif
                                    <span class="text-danger fw-bold">₹{{ number_format($product->price, 2) }}</span>
                                </div>
                                <div class="text-muted small">Stock: {{ $product->quantity }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- No Products Message -->
                    <div id="noProductsMessage" class="text-center text-muted py-5" style="display: none;">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-2">No products found</p>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar - Billing Section -->
            <div class="col-md-5 col-lg-4">
                <div class="bg-white rounded-3 p-3 shadow-sm position-sticky billing-section" style="top: 80px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Billing Section</h5>
                    </div>

                    <!-- Item Code Search -->
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-upc-scan"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   placeholder="Scan Barcode or Enter Item Code" 
                                   id="itemCodeInput"
                                   autocomplete="off"
                                   autofocus>
                            <button class="btn btn-primary" type="button" id="openCameraScanBtn" title="Scan with Camera">
                                <i class="bi bi-camera"></i>
                            </button>
                        </div>
                        <small class="text-muted">Type code, use scanner, or tap camera icon</small>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button class="btn btn-warning flex-fill" id="clearCartBtn">
                            <i class="bi bi-trash me-1"></i>Clear Cart
                        </button>
                    </div>

                    <!-- Cart Items -->
                    <div class="cart-section mb-3">
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-center">QTY</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-center">Del</th>
                                    </tr>
                                </thead>
                                <tbody id="cartItems">
                                    <tr id="emptyCartRow">
                                        <td colspan="4" class="text-center text-muted">Cart is empty</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sub total :</span>
                            <span class="fw-semibold" id="subtotal">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (GST) :</span>
                            <span class="fw-semibold" id="taxAmount">₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 fs-5 fw-bold">
                            <span>Total :</span>
                            <span class="text-success" id="total">₹0.00</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <button class="btn btn-warning flex-fill py-2" id="cancelOrderBtn">
                            <i class="bi bi-x-circle me-1"></i>Cancel Order
                        </button>
                        <button class="btn btn-success flex-fill py-2" id="placeOrderBtn">
                            <i class="bi bi-check-circle me-1"></i>Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barcode Scanner Modal -->
    <div class="modal fade" id="barcodeScannerModal" tabindex="-1" aria-labelledby="barcodeScannerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="barcodeScannerModalLabel">
                        <i class="bi bi-camera me-2"></i>Scan Barcode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="reader" style="width: 100%;"></div>
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Position the barcode within the camera frame</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>    <!-- Html5-QRCode for Barcode Scanning -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>    
    <script>
        // Initialize Swiper
        const swiper = new Swiper('.categorySwiper', {
            slidesPerView: 'auto',
            spaceBetween: 10,
            freeMode: true,
        });

        // Cart management
        let cart = [];
        const products = @json($products);

        // Category Filtering
        document.querySelectorAll('.category-card').forEach(card => {
            card.addEventListener('click', function() {
                // Remove active class from all categories
                document.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
                // Add active class to clicked category
                this.classList.add('active');
                
                const categoryId = this.dataset.categoryId;
                filterProducts(categoryId);
            });
        });

        function filterProducts(categoryId) {
            const productItems = document.querySelectorAll('.product-item');
            const searchTerm = document.getElementById('productSearch').value.toLowerCase();
            const noProductsMessage = document.getElementById('noProductsMessage');
            const productGrid = document.getElementById('productGrid');
            let visibleCount = 0;
            
            productItems.forEach(item => {
                const productCard = item.querySelector('.product-card');
                const productName = item.querySelector('.product-name').textContent.toLowerCase();
                const matchesCategory = categoryId === 'all' || item.dataset.categoryId === categoryId;
                const matchesSearch = searchTerm === '' || productName.includes(searchTerm);
                
                if (matchesCategory && matchesSearch) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Update product count
            document.getElementById('productCount').textContent = visibleCount;
            
            // Show/hide no products message
            if (visibleCount === 0) {
                productGrid.style.display = 'none';
                noProductsMessage.style.display = 'block';
            } else {
                productGrid.style.display = 'flex';
                noProductsMessage.style.display = 'none';
            }
        }

        // Product Search
        document.getElementById('productSearch').addEventListener('input', function() {
            const activeCategoryCard = document.querySelector('.category-card.active');
            const categoryId = activeCategoryCard ? activeCategoryCard.dataset.categoryId : 'all';
            filterProducts(categoryId);
        });

        // Item Code Search (Barcode Scanner Support)
        const itemCodeInput = document.getElementById('itemCodeInput');
        
        itemCodeInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const itemCode = this.value.trim();
                if (!itemCode) return;

                console.log('Searching for item code:', itemCode);
                console.log('Total products available:', products.length);
                
                // Show searching feedback
                this.classList.add('border-primary');
                
                // Search in products by item_code (case-insensitive)
                let foundProduct = products.find(p => {
                    if (!p.item_code) return false;
                    const match = p.item_code.toUpperCase() === itemCode.toUpperCase();
                    if (match) console.log('Found product:', p.name, 'with code:', p.item_code);
                    return match;
                });
                
                if (foundProduct) {
                    console.log('Product found:', foundProduct);
                    // Check if it has variations
                    if (foundProduct.variations && foundProduct.variations.length > 0) {
                        showVariationSelector(foundProduct);
                    } else {
                        addToCart(foundProduct, null);
                    }
                    this.value = '';
                    this.classList.remove('border-primary');
                    return;
                }

                // Search in product variations by SKU
                console.log('Product not found by item_code, searching variations...');
                let foundVariation = null;
                let parentProduct = null;
                
                for (let product of products) {
                    if (product.variations && product.variations.length > 0) {
                        const variation = product.variations.find(v => {
                            if (!v.sku) return false;
                            return v.sku.toUpperCase() === itemCode.toUpperCase();
                        });
                        if (variation) {
                            foundVariation = variation;
                            parentProduct = product;
                            console.log('Found variation:', variation.name, 'in product:', product.name);
                            break;
                        }
                    }
                }

                if (foundVariation && parentProduct) {
                    if (foundVariation.quantity <= 0) {
                        Swal.fire('Out of Stock', 'This variation is currently out of stock', 'warning');
                    } else {
                        addToCart(parentProduct, foundVariation);
                    }
                    this.value = '';
                    this.classList.remove('border-primary');
                } else {
                    console.log('Not found. Searched code:', itemCode);
                    console.log('Available item codes:', products.filter(p => p.item_code).map(p => p.item_code).join(', '));
                    Swal.fire({
                        title: 'Not Found',
                        text: `Product with code "${itemCode}" not found`,
                        icon: 'warning',
                        timer: 2000
                    });
                    this.value = '';
                    this.classList.remove('border-primary');
                }
            }
        });
        
        // Keep focus on barcode input for continuous scanning
        itemCodeInput.addEventListener('blur', function() {
            setTimeout(() => this.focus(), 100);
        });

        // Camera Barcode Scanner
        let html5QrCode = null;
        const scannerModalElement = document.getElementById('barcodeScannerModal');
        const scannerModal = new bootstrap.Modal(scannerModalElement);
        
        // Function to start camera scanning
        function startCameraScanning() {
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("reader");
            }
            
            // Start scanning
            html5QrCode.start(
                { facingMode: "environment" }, // Use back camera
                {
                    fps: 10,
                    qrbox: { width: 250, height: 150 },
                    aspectRatio: 1.777778,
                    supportedScanTypes: [
                        Html5QrcodeScanType.SCAN_TYPE_CAMERA
                    ]
                },
                (decodedText, decodedResult) => {
                    // Successfully scanned
                    console.log('Scanned barcode:', decodedText);
                    
                    // Stop scanning
                    html5QrCode.stop().then(() => {
                        scannerModal.hide();
                        
                        // Set the scanned code in the input and trigger search
                        itemCodeInput.value = decodedText;
                        itemCodeInput.dispatchEvent(new KeyboardEvent('keypress', { key: 'Enter' }));
                    }).catch(err => {
                        console.error('Error stopping scanner:', err);
                        scannerModal.hide();
                    });
                },
                (errorMessage) => {
                    // Scanning error (can be ignored if user just moving camera)
                    // console.log('Scan error:', errorMessage);
                }
            ).catch(err => {
                console.error('Error starting camera:', err);
                Swal.fire({
                    title: 'Camera Error',
                    html: 'Unable to access camera.<br><br>' +
                          '<strong>Possible reasons:</strong><br>' +
                          '• Camera permission not granted<br>' +
                          '• Camera is in use by another app<br>' +
                          '• Using HTTP instead of HTTPS<br><br>' +
                          '<small>Try using a mobile barcode scanner app instead.</small>',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                scannerModal.hide();
            });
        }
        
        // Function to stop camera scanning
        function stopCameraScanning() {
            if (html5QrCode && html5QrCode.isScanning) {
                html5QrCode.stop().catch(err => {
                    console.error('Error stopping scanner:', err);
                });
            }
        }
        
        // Open camera scanner button
        document.getElementById('openCameraScanBtn').addEventListener('click', function() {
            console.log('Camera scan button clicked');
            scannerModal.show();
        });
        
        // Start scanner when modal is shown
        scannerModalElement.addEventListener('shown.bs.modal', function() {
            console.log('Modal shown, starting camera...');
            startCameraScanning();
        });
        
        // Stop scanner when modal is closed
        scannerModalElement.addEventListener('hidden.bs.modal', function() {
            console.log('Modal hidden, stopping camera...');
            stopCameraScanning();
        });

        // Add product to cart
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('click', function() {
                const productId = parseInt(this.dataset.productId);
                const product = products.find(p => p.id === productId);
                
                // Check if product has variations
                if (product.variations && product.variations.length > 0) {
                    showVariationSelector(product);
                } else {
                    addToCart(product, null);
                }
            });
        });

        async function showVariationSelector(product) {
            const variationOptions = {};
            product.variations.forEach(variation => {
                const stockText = variation.quantity > 0 ? `(Stock: ${variation.quantity})` : '(Out of Stock)';
                const priceText = `₹${parseFloat(variation.price).toFixed(2)}`;
                variationOptions[variation.id] = `${variation.name} - ${priceText} ${stockText}`;
            });

            const { value: variationId } = await Swal.fire({
                title: 'Select Variation',
                html: `<p class="mb-3">${product.name}</p>`,
                input: 'select',
                inputOptions: variationOptions,
                inputPlaceholder: 'Choose size/weight',
                showCancelButton: true,
                confirmButtonText: 'Add to Cart',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please select a variation!';
                    }
                }
            });

            if (variationId) {
                const selectedVariation = product.variations.find(v => v.id == variationId);
                if (selectedVariation.quantity <= 0) {
                    Swal.fire('Out of Stock', 'This variation is currently out of stock', 'warning');
                    return;
                }
                addToCart(product, selectedVariation);
            }
        }

        function addToCart(product, variation = null) {
            const cartItemId = variation ? `${product.id}_${variation.id}` : product.id;
            const existingItem = cart.find(item => item.cart_id === cartItemId);
            
            const itemPrice = variation ? parseFloat(variation.price) : parseFloat(product.price);
            const itemStock = variation ? variation.quantity : product.quantity;
            const itemName = variation ? `${product.name} (${variation.name})` : product.name;
            const gstRate = variation ? parseFloat(variation.gst_rate || 0) : parseFloat(product.gst_rate || 0);
            
            if (existingItem) {
                if (existingItem.quantity < itemStock) {
                    existingItem.quantity++;
                } else {
                    Swal.fire('Out of Stock', 'No more stock available for this item', 'warning');
                    return;
                }
            } else {
                cart.push({
                    cart_id: cartItemId,
                    id: product.id,
                    name: itemName,
                    price: itemPrice,
                    gst_rate: gstRate,
                    quantity: 1,
                    max_quantity: itemStock,
                    icon: product.icon || '📦',
                    image: product.image || null,
                    variation_id: variation ? variation.id : null,
                    variation_name: variation ? variation.name : null
                });
            }
            
            updateCart();
        }

        function updateCart() {
            const cartItemsContainer = document.getElementById('cartItems');
            
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = '<tr id="emptyCartRow"><td colspan="4" class="text-center text-muted">Cart is empty</td></tr>';
            } else {
                const cartHTML = cart.map((item, index) => `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                ${item.image ? 
                                    `<img src="/storage/${item.image}" alt="${item.name}" style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px; margin-right: 8px;">` 
                                    : `<span class="me-2">${item.icon}</span>`
                                }
                                <small>${item.name}</small>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary" onclick="updateQuantity(${index}, -1)">-</button>
                                <input type="text" class="form-control form-control-sm text-center" 
                                       value="${item.quantity}" style="max-width: 40px;" readonly>
                                <button type="button" class="btn btn-outline-secondary" onclick="updateQuantity(${index}, 1)">+</button>
                            </div>
                        </td>
                        <td class="text-end text-danger fw-semibold">₹${(item.price * item.quantity).toFixed(2)}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-link text-danger" onclick="removeFromCart(${index})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                
                cartItemsContainer.innerHTML = cartHTML;
            }
            
            updateTotals();
        }

        function updateQuantity(index, change) {
            const item = cart[index];
            const newQuantity = item.quantity + change;
            
            if (newQuantity <= 0) {
                removeFromCart(index);
            } else if (newQuantity <= item.max_quantity) {
                item.quantity = newQuantity;
                updateCart();
            } else {
                Swal.fire('Out of Stock', 'No more stock available for this product', 'warning');
            }
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCart();
        }

        function updateTotals() {
            // Calculate subtotal (without tax)
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            // Calculate total tax amount
            const taxAmount = cart.reduce((sum, item) => {
                const itemSubtotal = item.price * item.quantity;
                const itemTax = (itemSubtotal * item.gst_rate) / 100;
                return sum + itemTax;
            }, 0);
            
            // Calculate total (subtotal + tax)
            const total = subtotal + taxAmount;
            
            document.getElementById('subtotal').textContent = `₹${subtotal.toFixed(2)}`;
            document.getElementById('taxAmount').textContent = `₹${taxAmount.toFixed(2)}`;
            document.getElementById('total').textContent = `₹${total.toFixed(2)}`;
        }

        // Clear cart
        document.getElementById('clearCartBtn').addEventListener('click', function() {
            Swal.fire({
                title: 'Clear Cart?',
                text: 'All items will be removed from the cart',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, clear it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    cart = [];
                    updateCart();
                    Swal.fire('Cleared!', 'Your cart has been cleared.', 'success');
                }
            });
        });

        // Cancel order
        document.getElementById('cancelOrderBtn').addEventListener('click', function() {
            cart = [];
            updateCart();
        });

        // Place order
        document.getElementById('placeOrderBtn').addEventListener('click', async function() {
            if (cart.length === 0) {
                Swal.fire('Empty Cart', 'Please add items to the cart before placing an order', 'warning');
                return;
            }

            const { value: paymentMethod } = await Swal.fire({
                title: 'Select Payment Method',
                input: 'select',
                inputOptions: {
                    'cash': 'Cash',
                    'card': 'Card',
                    'upi': 'UPI'
                },
                inputPlaceholder: 'Select payment method',
                showCancelButton: true,
                inputValidator: (value) => {
                    if (!value) {
                        return 'You need to select a payment method!';
                    }
                }
            });

            if (paymentMethod) {
                // Calculate totals with tax
                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const taxAmount = cart.reduce((sum, item) => {
                    const itemSubtotal = item.price * item.quantity;
                    return sum + ((itemSubtotal * item.gst_rate) / 100);
                }, 0);
                const total = subtotal + taxAmount;

                const { value: paidAmount } = await Swal.fire({
                    title: 'Enter Amount Paid',
                    input: 'number',
                    inputLabel: `Total: ₹${total.toFixed(2)} (Inc. Tax: ₹${taxAmount.toFixed(2)})`,
                    inputPlaceholder: 'Enter amount',
                    showCancelButton: true,
                    inputValidator: (value) => {
                        if (!value || parseFloat(value) < total) {
                            return 'Please enter sufficient amount!';
                        }
                    }
                });

                if (paidAmount) {
                    const changeAmount = parseFloat(paidAmount) - total;

                    // Send to server
                    fetch('{{ route("pos.sale.create") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            items: cart.map(item => {
                                const itemSubtotal = item.price * item.quantity;
                                const itemGstAmount = (itemSubtotal * item.gst_rate) / 100;
                                return {
                                    product_id: item.id,
                                    quantity: item.quantity,
                                    price: item.price,
                                    gst_rate: item.gst_rate,
                                    gst_amount: itemGstAmount,
                                    subtotal: itemSubtotal,
                                    product_variation_id: item.variation_id,
                                    variation_name: item.variation_name
                                };
                            }),
                            subtotal: subtotal,
                            tax_amount: taxAmount,
                            total: total,
                            paid_amount: parseFloat(paidAmount),
                            change_amount: changeAmount,
                            payment_method: paymentMethod
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Clear cart first
                            cart = [];
                            updateCart();
                            
                            // Show success message with print option
                            Swal.fire({
                                title: 'Order Placed Successfully!',
                                html: `
                                    <div class="text-start">
                                        <p class="mb-2"><strong>Invoice:</strong> ${data.sale.invoice_number}</p>
                                        <p class="mb-2"><strong>Total:</strong> ₹${total.toFixed(2)}</p>
                                        <p class="mb-2"><strong>Paid:</strong> ₹${paidAmount}</p>
                                        ${changeAmount > 0 ? `<p class="mb-2"><strong>Change:</strong> ₹${changeAmount.toFixed(2)}</p>` : ''}
                                        <hr>
                                        <p class="text-center text-muted">Would you like to print the invoice?</p>
                                    </div>
                                `,
                                icon: 'success',
                                showCloseButton: true,
                                showCancelButton: true,
                                showConfirmButton: true,
                                confirmButtonText: '<i class="bi bi-printer me-2"></i>Print Invoice',
                                cancelButtonText: 'Close',
                                confirmButtonColor: '#28a745',
                                cancelButtonColor: '#6c757d',
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Open print invoice in new window
                                    window.open(`/pos/my-sales/${data.sale.id}`, '_blank');
                                }
                            });
                        } else {
                            Swal.fire('Error', data.message || 'Failed to place order', 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error', 'Failed to place order', 'error');
                        console.error('Error:', error);
                    });
                }
            }
        });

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
