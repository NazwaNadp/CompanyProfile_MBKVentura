@extends('layouts.admin')
@section('title','Edit Produk / Layanan')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Edit Produk / Layanan</h6>
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @php $isEdit = isset($product); @endphp
<div class="mb-3">
    <label class="form-label fw-semibold">Nama Produk/Layanan <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $product->name ?? '') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">Kategori</label>
        <input type="text" name="category" class="form-control @error('category') is-invalid @enderror"
               value="{{ old('category', $product->category ?? '') }}" placeholder="cth: Pembiayaan">
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">Plafon</label>
        <input type="text" name="plafon" class="form-control @error('plafon') is-invalid @enderror"
               value="{{ old('plafon', $product->plafon ?? '') }}" placeholder="cth: Rp 1 Juta – Rp 15 Juta">
        @error('plafon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">Jangka Waktu</label>
        <input type="text" name="jangka_waktu" class="form-control @error('jangka_waktu') is-invalid @enderror"
               value="{{ old('jangka_waktu', $product->jangka_waktu ?? '') }}" placeholder="cth: 12 – 18 Bulan">
        @error('jangka_waktu')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
    <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Gambar</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if(isset($product) && $product->image)
    <div class="mt-2"><img src="{{ $product->imageUrl() }}" height="80" class="rounded border"> <small class="text-muted ms-2">Gambar saat ini</small></div>
    @endif
</div>
<div class="mb-3 form-check">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input"
           {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Aktifkan produk ini</label>
</div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Perbarui</button>
        </form>
    </div>
</div>
@endsection
