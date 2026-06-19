@extends('layouts.front')
@section('title', $article->title)
@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <a href="{{ route('news') }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            @if($article->category)<span class="badge bg-primary mb-2">{{ $article->category }}</span>@endif
            <h1 class="fw-bold mb-2">{{ $article->title }}</h1>
            <p class="text-muted small mb-4">
                <i class="fas fa-calendar me-1"></i> {{ $article->published_at?->format('d M Y') }}
                @if($article->author) &nbsp;|&nbsp; <i class="fas fa-user me-1"></i> {{ $article->author->name }}@endif
            </p>
            @if($article->image && $article->image !== 'placeholder.jpg')
            <img src="{{ $article->imageUrl() }}" class="img-fluid rounded mb-4 w-100" style="max-height:400px;object-fit:cover;" alt="{{ $article->title }}">
            @endif
            <div class="article-content">{!! $article->content !!}</div>
        </div>
        <div class="col-lg-4 mt-5 mt-lg-0">
            <h5 class="section-title mb-3">Artikel Terkait</h5>
            @foreach($related as $r)
            <div class="card mb-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold small">{{ $r->title }}</h6>
                    <small class="text-muted">{{ $r->published_at?->format('d M Y') }}</small><br>
                    <a href="{{ route('news.detail', $r->slug) }}" class="btn btn-sm btn-outline-primary mt-2">Baca</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
