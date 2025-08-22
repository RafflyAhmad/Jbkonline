

@section('content-dashboard')
<!-- Bootstrap Sidebar Layout -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
            <div class="position-sticky pt-3">
                <div class="text-center mb-4">
                    <svg class="bi bi-bootstrap text-light" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                        <path d="..."/>
                    </svg>
                </div>
@php
    if (!function_exists('getUnreadMessageCount')) {
        include app_path('Helpers/MessageHelper.php');
    }
    $unreadCount = getUnreadMessageCount();
@endphp
<ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white active d-flex align-items-center" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" href="{{ route('product') }}">
                            <i class="bi bi-box-seam me-2"></i> <span>Produk</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" href="{{ route('category') }}">
                            <i class="bi bi-tags me-2"></i> <span>Kategori</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-2"></i> <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center justify-content-between" href="{{ route('admin.chat.customer') }}">
                            <span><i class="bi bi-chat-dots me-2"></i> Chat Kostumer</span>
                            @if($unreadCount > 0)
                                <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" href="{{ route('profile') }}">
                            <i class="bi bi-person me-2"></i> <span>Profil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="nav-link text-white bg-transparent border-0 d-flex align-items-center" style="padding:0;">
                                <i class="bi bi-box-arrow-right me-2"></i> <span>Log Out</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4 bg-light">
            <!-- Top Navbar -->


            <!-- Content -->
            @yield('content-dashboard')
        </main>
    </div>
</div>
