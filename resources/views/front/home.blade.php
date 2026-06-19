@extends('layouts.front')
@section('title','Beranda')
@section('content')

{{-- Hero --}}
<section class="hero-section">
    <div class="container text-center">
        <span class="badge bg-warning text-dark mb-3 px-3 py-2">Lembaga Keuangan Mikro Terpercaya</span>
        <h1 class="display-5 fw-bold mb-3">Berdaya Bersama<br><span style="color:#FFB800">MBK Ventura</span></h1>
        <p class="lead mb-4 opacity-75">Memberikan modal kerja kepada perempuan berpenghasilan rendah untuk meningkatkan taraf hidup dan mewujudkan kemandirian ekonomi keluarga.</p>
        <a href="{{ route('products') }}" class="btn btn-warning btn-lg me-2 fw-bold text-white">Produk Kami</a>
        <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">Tentang MBK</a>
    </div>
</section>

{{-- Stats --}}
<section class="py-4 bg-light">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <div class="py-3"><div class="h3 fw-bold" style="color:#003399">1.5 Juta+</div><div class="small text-muted">Nasabah Perempuan</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="py-3"><div class="h3 fw-bold" style="color:#003399">700+</div><div class="small text-muted">Cabang</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="py-3"><div class="h3 fw-bold" style="color:#003399">2003</div><div class="small text-muted">Tahun Berdiri</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="py-3"><div class="h3 fw-bold" style="color:#003399">5000+</div><div class="small text-muted">Karyawan</div></div>
            </div>
        </div>
    </div>
</section>

{{-- Produk --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Produk &amp; Layanan</h2>
        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="mb-3" style="width:48px;height:48px;background:#e8eeff;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-hand-holding-usd" style="color:#003399;font-size:1.3rem;"></i>
                        </div>
                        <h5 class="fw-bold">{{ $product->name }}</h5>
                        @if($product->plafon)<p class="small text-muted mb-1"><i class="fas fa-coins me-1 text-warning"></i> Plafon: {{ $product->plafon }}</p>@endif
                        @if($product->jangka_waktu)<p class="small text-muted mb-2"><i class="fas fa-clock me-1 text-warning"></i> Jangka waktu: {{ $product->jangka_waktu }}</p>@endif
                        <p class="text-muted small">{{ Str::limit($product->description, 100) }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12"><p class="text-muted">Belum ada data produk.</p></div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('products') }}" class="btn btn-mbk">Lihat Semua Produk</a>
        </div>
    </div>
</section>

{{-- Berita Terbaru --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title mb-4">Berita Terbaru</h2>
        <div class="row g-4">
            @forelse($latestArticles as $article)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        @if($article->category)<span class="badge bg-primary mb-2">{{ $article->category }}</span>@endif
                        <h6 class="fw-bold">{{ $article->title }}</h6>
                        <p class="small text-muted">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 90) }}</p>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <small class="text-muted">{{ $article->published_at?->format('d M Y') }}</small>
                            <a href="{{ route('news.detail', $article->slug) }}" class="btn btn-sm btn-outline-primary">Baca</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12"><p class="text-muted">Belum ada berita.</p></div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('news') }}" class="btn btn-mbk">Semua Berita</a>
        </div>
    </div>
</section>

{{-- Galeri --}}
@if($galleries->count())
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Galeri Kegiatan</h2>
        <div class="row g-2">
            @foreach($galleries->take(6) as $g)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="ratio ratio-1x1 rounded overflow-hidden bg-secondary">
                    @if($g->image && $g->image !== 'placeholder.jpg')
                        <img src="{{ $g->imageUrl() }}" alt="{{ $g->title }}" class="object-fit-cover w-100 h-100">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light text-muted small text-center p-2">{{ $g->title }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('gallery') }}" class="btn btn-mbk">Lihat Galeri</a>
        </div>
    </div>
</section>
@endif
@endsection
