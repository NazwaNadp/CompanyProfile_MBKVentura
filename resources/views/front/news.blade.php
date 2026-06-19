@extends('layouts.front')
@section('title','Berita')
@section('content')
<div class="py-5 bg-light">
    <div class="container">
        <h1 class="section-title mb-2">Berita &amp; Artikel</h1>
        <p class="text-muted">Informasi terkini seputar MBK Ventura</p>
    </div>
</div>
<div class="container py-5">
    <div class="row g-4">
        @forelse($articles as $article)
        <div class="col-md-4">
            <div class="card h-100">
                @if($article->image && $article->image !== 'placeholder.jpg')
                <img src="{{ $article->imageUrl() }}" class="card-img-top" style="height:180px;object-fit:cover;" alt="{{ $article->title }}">
                @endif
                <div class="card-body p-4">
                    @if($article->category)<span class="badge bg-primary mb-2">{{ $article->category }}</span>@endif
                    <h6 class="fw-bold">{{ $article->title }}</h6>
                    <p class="small text-muted">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <small class="text-muted">{{ $article->published_at?->format('d M Y') }}</small>
                        <a href="{{ route('news.detail', $article->slug) }}" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><p class="text-muted">Belum ada berita.</p></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $articles->links() }}</div>
</div>
@endsection
