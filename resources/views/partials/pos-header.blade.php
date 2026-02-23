<!-- Header -->
<header class="bg-white shadow-sm py-2 py-md-3 sticky-top">
    <div class="container-fluid px-3">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Logo Section -->
            <div class="logo-container d-flex align-items-center flex-shrink-0">
                @if(isset($settings) && $settings && $settings->store_logo)
                    <img src="{{ asset('storage/' . $settings->store_logo) }}" alt="{{ $settings->store_name }}" 
                        class="d-none d-md-block" style="height: 40px; object-fit: contain;">
                    <img src="{{ asset('storage/' . $settings->store_logo) }}" alt="{{ $settings->store_name }}" 
                        class="d-block d-md-none" style="height: 32px; object-fit: contain;">
                @else
                    <h4 class="mb-0 fw-bold d-none d-md-block">{{ isset($settings) && $settings ? $settings->store_name : 'Grostore' }} POS</h4>
                    <h5 class="mb-0 fw-bold d-block d-md-none">{{ isset($settings) && $settings ? $settings->store_name : 'Grostore' }}</h5>
                @endif
            </div>

            <!-- Page Title - Hidden on Mobile -->
            <div class="flex-grow-1 text-center d-none d-md-block">
                <h5 class="mb-0 text-muted">{{ $pageTitle ?? 'POS Dashboard' }}</h5>
            </div>

            <!-- Actions Section -->
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <!-- Sidebar Toggle -->
                <button class="btn btn-link text-dark p-2" id="sidebarToggle" title="Menu">
                    <i class="bi bi-grid-3x3-gap fs-5"></i>
                </button>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="btn p-0 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=28a745&color=fff&size=128"
                            alt="User" class="rounded-circle" style="width: 38px; height: 38px;">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="px-3 py-2 border-bottom">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=28a745&color=fff&size=64"
                                    alt="User" class="rounded-circle me-2" style="width: 40px; height: 40px;">
                                <div>
                                    <div class="fw-bold small">{{ auth()->user()->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                                </div>
                            </div>
                        </li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
