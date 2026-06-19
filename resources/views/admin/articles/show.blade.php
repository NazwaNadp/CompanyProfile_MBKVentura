@extends('layouts.admin')
@section('title','Detail Artikel')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between">
        <h6 class="mb-0 fw-bold">Detail Artikel</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <h4 class="fw-bold">{{ $article->title }}</h4>
        <p class="text-muted small">
            <span class="badge bg-primary">{{ $article->category }}</span>
            &nbsp;{{ $article->published_at?->format('d M Y') }}
            &nbsp;<span class="badge {{ $article->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $article->is_published ? 'Publik' : 'Draft' }}</span>
        </p>
        @if($article->image && $article->image !== 'placeholder.jpg')
        <img src="{{ $article->imageUrl() }}" class="img-fluid rounded mb-3" style="max-height:300px;object-fit:cover;">
        @endif
        <div>{!! $article->content !!}</div>
    </div>
</div>
@endsection
