@extends('layouts.front')
@section('title','Galeri')
@section('content')
<div class="py-5 bg-light">
    <div class="container">
        <h1 class="section-title mb-2">Galeri Kegiatan</h1>
        <p class="text-muted">Dokumentasi kegiatan MBK Ventura</p>
    </div>
</div>
<div class="container py-5">
    <div class="row g-3">
        @forelse($galleries as $gallery)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100">
                <div class="ratio ratio-4x3 bg-light">
                    @if($gallery->image && $gallery->image !== 'placeholder.jpg')
                    <img src="{{ $gallery->imageUrl() }}" class="object-fit-cover rounded-top" alt="{{ $gallery->title }}">
                    @else
                    <div class="d-flex align-items-center justify-content-center text-muted small p-2 text-center"><i class="fas fa-image me-1"></i>{{ $gallery->title }}</div>
                    @endif
                </div>
                <div class="card-body p-2 text-center">
                    <small class="fw-semibold">{{ $gallery->title }}</small>
                    @if($gallery->category)<br><span class="badge bg-secondary">{{ $gallery->category }}</span>@endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><p class="text-muted">Belum ada foto di galeri.</p></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $galleries->links() }}</div>
</div>
@endsection
