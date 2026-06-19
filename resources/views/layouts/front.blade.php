<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MBK Ventura') – PT Mitra Bisnis Keluarga Ventura</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root{--mbk-blue:#003399;--mbk-gold:#FFB800;}
        body{font-family:'Segoe UI',sans-serif;}
        .navbar-brand{font-weight:800;color:var(--mbk-blue)!important;font-size:1.4rem;}
        .navbar-brand span{color:var(--mbk-gold);}
        .nav-link:hover,.nav-link.active{color:var(--mbk-gold)!important;}
        .hero-section{background:linear-gradient(135deg,var(--mbk-blue) 0%,#001a66 100%);color:#fff;padding:80px 0;}
        .btn-mbk{background:var(--mbk-blue);border-color:var(--mbk-blue);color:#fff;}
        .btn-mbk:hover{background:#002280;color:#fff;}
        .btn-mbk-gold{background:var(--mbk-gold);border-color:var(--mbk-gold);color:#fff;}
        .section-title{font-weight:700;color:var(--mbk-blue);border-left:5px solid var(--mbk-gold);padding-left:12px;}
        .card{border:none;box-shadow:0 2px 12px rgba(0,0,0,.08);transition:.2s;}
        .card:hover{box-shadow:0 6px 20px rgba(0,0,0,.14);}
        footer{background:var(--mbk-blue);}
        footer a{color:#aac;text-decoration:none;}footer a:hover{color:var(--mbk-gold);}
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">MBK<span>Ventura</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products*') ? 'active fw-semibold' : '' }}" href="{{ route('products') }}">Produk &amp; Layanan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('news*') ? 'active fw-semibold' : '' }}" href="{{ route('news') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active fw-semibold' : '' }}" href="{{ route('gallery') }}">Galeri</a></li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<footer class="pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="text-white fw-bold">MBK Ventura</h5>
                <p class="text-secondary small">PT Mitra Bisnis Keluarga Ventura – Lembaga Keuangan Mikro yang memberdayakan perempuan berpenghasilan rendah di Indonesia.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Menu</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('products') }}">Produk &amp; Layanan</a></li>
                    <li><a href="{{ route('news') }}">Berita</a></li>
                    <li><a href="{{ route('gallery') }}">Galeri</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Kontak</h6>
                <p class="small text-secondary">Synergy Building Lt.16, Jl. Jalur Sutera Barat Kav.17, Tangerang 15143</p>
                <p class="small text-secondary"><i class="fa fa-phone me-1"></i> +62 21 3972 9909</p>
                <p class="small text-secondary"><i class="fa fa-envelope me-1"></i> communications.officer@mbk-ventura.com</p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small text-secondary mb-0">&copy; {{ date('Y') }} PT Mitra Bisnis Keluarga Ventura. All rights reserved.</p>
    </div>
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
