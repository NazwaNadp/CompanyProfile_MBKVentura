@extends('layouts.front')
@section('title','Produk & Layanan')
@section('content')
<div class="py-5 bg-light">
    <div class="container">
        <h1 class="section-title mb-2">Produk &amp; Layanan</h1>
        <p class="text-muted">Solusi pembiayaan mikro untuk perempuan berpenghasilan rendah</p>
    </div>
</div>
<div class="container py-5">
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-md-4">
            <div class="card h-100">
                @if($product->image && $product->image !== 'placeholder.jpg')
                <img src="{{ $product->imageUrl() }}" class="card-img-top" style="height:200px;object-fit:cover;" alt="{{ $product->name }}">
                @endif
                <div class="card-body p-4">
                    <span class="badge bg-secondary mb-2">{{ $product->category }}</span>
                    <h5 class="fw-bold">{{ $product->name }}</h5>
                    @if($product->plafon)<p class="small text-muted mb-1"><i class="fas fa-coins me-1 text-warning"></i> Plafon: <strong>{{ $product->plafon }}</strong></p>@endif
                    @if($product->jangka_waktu)<p class="small text-muted mb-2"><i class="fas fa-clock me-1 text-warning"></i> Jangka: <strong>{{ $product->jangka_waktu }}</strong></p>@endif
                    <p class="text-muted small">{{ $product->description }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><p class="text-muted">Belum ada produk tersedia.</p></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
