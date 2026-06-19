@extends('layouts.admin')
@section('title','Edit Profil Perusahaan')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Edit Profil Perusahaan</h6>
        <a href="{{ route('admin.profiles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.profiles.update', $profile) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
    <label class="form-label fw-semibold">Bagian/Section <span class="text-danger">*</span></label>
    <select name="section" class="form-select @error('section') is-invalid @enderror" required>
        <option value="">-- Pilih Bagian --</option>
        @foreach(['Tentang Kami','Visi & Misi','Sejarah','Struktur Organisasi','Lainnya'] as $s)
        <option value="{{ $s }}" {{ old('section', $profile->section ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
    </select>
    @error('section')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $profile->title ?? '') }}" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Konten <span class="text-danger">*</span></label>
    <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $profile->content ?? '') }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Urutan</label>
    <input type="number" name="order" class="form-control @error('order') is-invalid @enderror"
           value="{{ old('order', $profile->order ?? 0) }}" min="0" style="max-width:120px">
    @error('order')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Gambar</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if(isset($profile) && $profile->image)
    <div class="mt-2"><img src="{{ $profile->imageUrl() }}" height="80" class="rounded border"> <small class="text-muted ms-2">Gambar saat ini</small></div>
    @endif
</div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Perbarui</button>
        </form>
    </div>
</div>
@endsection
