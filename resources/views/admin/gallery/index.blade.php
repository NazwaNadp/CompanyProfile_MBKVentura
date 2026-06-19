@extends('layouts.admin')
@section('title','Galeri')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah
    </a>
</div>
<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-3 d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari..." value="{{ request('search') }}" style="max-width:300px">
            <button class="btn btn-sm btn-secondary">Cari</button>
            @if(request('search'))<a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Foto</th><th>Judul</th><th>Kategori</th><th>Aksi</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($galleries as $gallery)
            <tr>
                <td>{{ $galleries->firstItem() + $loop->index }}</td>
                <td><img src="{{ $gallery->imageUrl() }}" height="50" class="rounded" onerror="this.src='https://via.placeholder.com/50'"></td>
                <td class="fw-semibold">{{ Str::limit($gallery->title,40) }}</td>
                <td><span class="badge bg-secondary">{{ $gallery->category ?? '-' }}</span></td>
                <td>
                    
                    <a href="{{ route('admin.gallery.edit', $gallery) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" class="d-inline"
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $galleries->links() }}
    </div>
</div>
@endsection
