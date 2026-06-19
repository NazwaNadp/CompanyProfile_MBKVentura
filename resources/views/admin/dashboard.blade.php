@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center p-4">
            <div class="mb-2" style="font-size:2rem;color:#003399"><i class="fas fa-newspaper"></i></div>
            <div class="h3 fw-bold mb-0">{{ $stats['articles'] }}</div>
            <div class="text-muted small">Artikel / Berita</div>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-primary mt-2">Kelola</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-4">
            <div class="mb-2" style="font-size:2rem;color:#FFB800"><i class="fas fa-box"></i></div>
            <div class="h3 fw-bold mb-0">{{ $stats['products'] }}</div>
            <div class="text-muted small">Produk / Layanan</div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-warning mt-2">Kelola</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-4">
            <div class="mb-2" style="font-size:2rem;color:#198754"><i class="fas fa-building"></i></div>
            <div class="h3 fw-bold mb-0">{{ $stats['profiles'] }}</div>
            <div class="text-muted small">Profil Perusahaan</div>
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-sm btn-outline-success mt-2">Kelola</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-4">
            <div class="mb-2" style="font-size:2rem;color:#dc3545"><i class="fas fa-images"></i></div>
            <div class="h3 fw-bold mb-0">{{ $stats['galleries'] }}</div>
            <div class="text-muted small">Galeri</div>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-danger mt-2">Kelola</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="fas fa-newspaper me-2 text-primary"></i>Artikel Terbaru</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Judul</th><th>Tanggal</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($latestArticles as $a)
                    <tr>
                        <td class="small">{{ Str::limit($a->title,40) }}</td>
                        <td class="small text-muted">{{ $a->published_at?->format('d M Y') }}</td>
                        <td><span class="badge {{ $a->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $a->is_published ? 'Publik' : 'Draft' }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-muted small text-center py-3">Belum ada artikel</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white"><a href="{{ route('admin.articles.index') }}" class="small">Lihat semua →</a></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="fas fa-box me-2 text-warning"></i>Produk Terbaru</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Nama</th><th>Plafon</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($latestProducts as $p)
                    <tr>
                        <td class="small">{{ Str::limit($p->name,35) }}</td>
                        <td class="small text-muted">{{ $p->plafon ?? '-' }}</td>
                        <td><span class="badge {{ $p->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-muted small text-center py-3">Belum ada produk</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white"><a href="{{ route('admin.products.index') }}" class="small">Lihat semua →</a></div>
        </div>
    </div>
</div>
@endsection
