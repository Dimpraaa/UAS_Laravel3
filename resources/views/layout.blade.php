<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shop_setting->shop_name ?? 'KOPIQ POS' }} - Point of Sale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            margin: 0;
        }

        /* Sidebar Wrapper */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            z-index: 1000;
            display: flex;
            flex-direction: column; /* Membuat isi sidebar tersusun vertikal */
        }

        /* Logo Toko */
        .brand-section {
            padding: 24px;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Menu Tengah (Bisa di-scroll) */
        .nav-container {
            flex: 1;
            overflow-y: auto;
            padding: 15px 0;
        }

        .nav-link {
            padding: 12px 20px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s;
            border-radius: 10px;
            margin: 2px 15px;
            text-decoration: none;
        }

        .nav-link:hover {
            background: #f1f5f9;
            color: #432818;
        }

        .nav-link.active {
            background: #432818;
            color: #ffffff;
        }

        .nav-link i {
            font-size: 1.2rem;
            margin-right: 12px;
        }

        /* Profile & Logout (Kiri Bawah) */
        .sidebar-footer {
            padding: 20px;
            background: #fff;
            border-top: 1px solid #f1f5f9;
        }

        .profile-card {
            display: flex;
            align-items: center;
            background: #f8fafc;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #eef2f6;
            margin-bottom: 12px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            background: #432818;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            margin-right: 12px;
            flex-shrink: 0;
        }

        /* Main Content Area */
        .main-content {
            margin-left: 280px;
            padding: 40px; /* Padding ditingkatkan karena header sudah tidak ada */
            min-height: 100vh;
        }

        /* Helper Styles */
        .text-xs { font-size: 0.7rem; }
        .border-dashed { border-style: dashed !important; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand-section">
            <div class="d-flex align-items-center">
                <div class="rounded-3 me-3 d-flex align-items-center justify-content-center" 
                     style="width: 42px; height: 42px; background: #432818; overflow: hidden;">
                    @if(isset($shop_setting->shop_logo) && $shop_setting->shop_logo)
                        <img src="{{ asset('uploads/logo/'.$shop_setting->shop_logo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="bi bi-cup-hot-fill text-white fs-5"></i>
                    @endif
                </div>
                <div class="overflow-hidden">
                    <h6 class="fw-bold m-0 text-dark text-truncate">{{ $shop_setting->shop_name ?? 'KOPIQ POS' }}</h6>
                    <small class="text-muted text-xs">Point of Sale System</small>
                </div>
            </div>
        </div>

        <div class="nav-container">
            <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            
            <a class="nav-link {{ Request::is('transaction') ? 'active' : '' }}" href="{{ route('transaction.create') }}">
                <i class="bi bi-cart-fill"></i> Transaksi
            </a>
            
            <a class="nav-link {{ Request::is('history') ? 'active' : '' }}" href="{{ route('history') }}">
                <i class="bi bi-clock-history"></i> Riwayat
            </a>

            @if(Auth::check() && Auth::user()->role == 'admin')
                <div class="px-4 mt-4 mb-2">
                    <small class="text-uppercase text-muted fw-bold text-xs" style="letter-spacing: 1px;">Administrator</small>
                </div>

                 <a class="nav-link {{ Request::is('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                <i class="bi bi-box-seam-fill"></i> Produk
            </a>
                
                <a class="nav-link {{ Request::is('report*') ? 'active' : '' }}" href="{{ route('report') }}">
                    <i class="bi bi-graph-up-arrow"></i> Laporan
                </a>

                <a class="nav-link {{ Request::is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people-fill"></i> Kelola User
                </a>

                <a class="nav-link {{ Request::is('settings*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                    <i class="bi bi-gear-fill"></i> Pengaturan
                </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <div class="profile-card">
                <div class="profile-avatar">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="m-0 fw-bold text-dark small text-truncate">{{ Auth::user()->name }}</p>
                    <p class="m-0 text-muted text-xs">{{ strtoupper(Auth::user()->role) }}</p>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-bold border-0 text-start ps-3 py-2" style="font-size: 0.85rem;">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar Aplikasi
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>