@extends('layouts.admin')
@section('title','Edit Artikel')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Edit Artikel</h6>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @php $isEdit = isset($article); @endphp
<div class="mb-3">
    <label class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $article->title ?? '') }}" placeholder="Masukkan judul artikel" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Kategori</label>
        <select name="category" class="form-select @error('category') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach(['Perusahaan','Penghargaan','Tips & Edukasi','Kegiatan','Lainnya'] as $cat)
            <option value="{{ $cat }}" {{ old('category', $article->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Tanggal Publikasi</label>
        <input type="date" name="published_at" class="form-control @error('published_at') is-invalid @enderror"
               value="{{ old('published_at', isset($article) ? $article->published_at?->format('Y-m-d') : date('Y-m-d')) }}">
        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Ringkasan (Excerpt)</label>
    <textarea name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror"
              placeholder="Ringkasan singkat artikel...">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
    @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
    <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror"
              placeholder="Tulis isi artikel di sini..." required>{{ old('content', $article->content ?? '') }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Gambar Utama</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if(isset($article) && $article->image)
    <div class="mt-2"><img src="{{ $article->imageUrl() }}" height="80" class="rounded border"> <small class="text-muted ms-2">Gambar saat ini</small></div>
    @endif
</div>
<div class="mb-3 form-check">
    <input type="hidden" name="is_published" value="0">
    <input type="checkbox" name="is_published" value="1" id="is_published" class="form-check-input"
           {{ old('is_published', $article->is_published ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_published">Publikasikan artikel</label>
</div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Perbarui Artikel</button>
        </form>
    </div>
</div>
@endsection
