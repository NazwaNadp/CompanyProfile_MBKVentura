@extends('layouts.admin')
@section('title','Edit Galeri')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Edit Galeri</h6>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.gallery.update', $gallery) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
    <label class="form-label fw-semibold">Judul Foto <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $gallery->title ?? '') }}" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Kategori</label>
    <select name="category" class="form-select @error('category') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        @foreach(['Kantor','Kegiatan','Event','Edukasi','Lainnya'] as $cat)
        <option value="{{ $cat }}" {{ old('category', $gallery->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
        @endforeach
    </select>
    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi</label>
    <textarea name="description" rows="2" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Gambar {{ !isset($gallery) ? '<span class="text-danger">*</span>' : '' }}</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" {{ !isset($gallery) ? 'required' : '' }}>
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if(isset($gallery) && $gallery->image && $gallery->image !== 'placeholder.jpg')
    <div class="mt-2"><img src="{{ $gallery->imageUrl() }}" height="80" class="rounded border"> <small class="text-muted ms-2">Gambar saat ini</small></div>
    @endif
</div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Perbarui</button>
        </form>
    </div>
</div>
@endsection
