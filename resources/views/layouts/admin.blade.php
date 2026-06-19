<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin – @yield('title','Dashboard') | MBK Ventura</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root{--mbk-blue:#003399;--mbk-gold:#FFB800;}
        body{background:#f4f6fb;}
        .sidebar{background:var(--mbk-blue);min-height:100vh;width:250px;position:fixed;top:0;left:0;z-index:100;}
        .sidebar .brand{padding:20px;border-bottom:1px solid rgba(255,255,255,.15);}
        .sidebar .brand a{color:#fff;text-decoration:none;font-weight:800;font-size:1.3rem;}
        .sidebar .brand span{color:var(--mbk-gold);}
        .sidebar .nav-link{color:rgba(255,255,255,.75);padding:10px 20px;display:flex;align-items:center;gap:10px;border-radius:6px;margin:2px 10px;}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{color:#fff;background:rgba(255,255,255,.15);}
        .sidebar .nav-link i{width:18px;text-align:center;}
        .sidebar .section-label{color:rgba(255,255,255,.4);font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;padding:16px 20px 4px;}
        .topbar{background:#fff;padding:12px 24px;border-bottom:1px solid #e0e6f0;display:flex;align-items:center;justify-content:space-between;}
        .main-content{margin-left:250px;padding:24px;}
        @media(max-width:768px){.sidebar{transform:translateX(-100%)}.main-content{margin-left:0;}}
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar">
    <div class="brand"><a href="{{ route('admin.dashboard') }}">MBK<span>Admin</span></a></div>
    <nav class="mt-3">
        <div class="section-label">Utama</div>
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <div class="section-label">Konten</div>
        <a class="nav-link {{ request()->routeIs('admin.articles*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">
            <i class="fas fa-newspaper"></i> Artikel / Berita
        </a>
        <a class="nav-link {{ request()->routeIs('admin.profiles*') ? 'active' : '' }}" href="{{ route('admin.profiles.index') }}">
            <i class="fas fa-building"></i> Profil Perusahaan
        </a>
        <a class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
            <i class="fas fa-box"></i> Produk &amp; Layanan
        </a>
        <a class="nav-link {{ request()->routeIs('admin.gallery*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}">
            <i class="fas fa-images"></i> Galeri
        </a>
        <div class="section-label">Akun</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link bg-transparent border-0 w-100 text-start">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </nav>
</div>
<div class="main-content">
    <div class="topbar mb-4 rounded">
        <div>
            <span class="fw-semibold">@yield('title','Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-user-circle text-secondary"></i>
            <span class="text-secondary small">{{ session('admin_name','Admin') }}</span>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary ms-2" target="_blank">
                <i class="fas fa-external-link-alt"></i> Lihat Website
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
