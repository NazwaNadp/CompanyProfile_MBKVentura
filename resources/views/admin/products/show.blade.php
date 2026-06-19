@extends('layouts.admin')
@section('title','Detail Produk')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between">
        <h6 class="mb-0 fw-bold">Detail Produk</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <h4 class="fw-bold">{{ $product->name }}</h4>
        <div class="row mb-3">
            <div class="col-auto"><span class="badge bg-secondary">{{ $product->category }}</span></div>
            <div class="col-auto"><span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
        </div>
        @if($product->plafon)<p><strong>Plafon:</strong> {{ $product->plafon }}</p>@endif
        @if($product->jangka_waktu)<p><strong>Jangka Waktu:</strong> {{ $product->jangka_waktu }}</p>@endif
        <p><strong>Deskripsi:</strong><br>{{ $product->description }}</p>
        @if($product->image)<img src="{{ $product->imageUrl() }}" class="img-fluid rounded" style="max-height:250px;object-fit:cover;">@endif
    </div>
</div>
@endsection
