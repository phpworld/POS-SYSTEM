<!-- Header -->
<header class="bg-white shadow-sm py-3 sticky-top">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-3">
                <div class="logo-container d-flex align-items-center">
                    @if(isset($settings) && $settings && $settings->store_logo)
                        <img src="{{ asset('storage/' . $settings->store_logo) }}" alt="{{ $settings->store_name }}" style="height: 40px; object-fit: contain;">
                    @else
                        <h4 class="mb-0 fw-bold">{{ isset($settings) && $settings ? $settings->store_name : 'Grostore' }} Admin</h4>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <h5 class="mb-0 text-center">{{ $pageTitle ?? 'Dashboard' }}</h5>
            </div>
            <div class="col-md-3 text-end">
                <button class="btn btn-link text-dark me-2" id="sidebarToggle">
                    <i class="bi bi-grid-3x3-gap fs-5"></i>
                </button>
                <div class="dropdown d-inline">
                    <button class="btn p-0 border-0 user-avatar-btn" type="button" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=28a745&color=fff&size=128"
                                alt="User" class="rounded-circle">
                        </div>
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
