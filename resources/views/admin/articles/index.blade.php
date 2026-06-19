@extends('layouts.admin')
@section('title','Artikel / Berita')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.articles.pdf', request()->query()) }}" class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf me-1"></i> Export PDF
        </a>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Artikel
        </a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-3 d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul..." value="{{ request('search') }}" style="max-width:300px">
            <button class="btn btn-sm btn-secondary">Cari</button>
            @if(request('search'))<a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($articles as $a)
            <tr>
                <td>{{ $articles->firstItem() + $loop->index }}</td>
                <td class="fw-semibold">{{ Str::limit($a->title, 50) }}</td>
                <td><span class="badge bg-primary">{{ $a->category ?? '-' }}</span></td>
                <td class="small text-muted">{{ $a->published_at?->format('d M Y') }}</td>
                <td><span class="badge {{ $a->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $a->is_published ? 'Publik' : 'Draft' }}</span></td>
                <td>
                    <a href="{{ route('admin.articles.show', $a) }}" class="btn btn-sm btn-outline-info" title="Detail"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.articles.destroy', $a) }}" class="d-inline"
                          onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $articles->links() }}
    </div>
</div>
@endsection
