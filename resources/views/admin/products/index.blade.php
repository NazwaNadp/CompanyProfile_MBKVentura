@extends('layouts.admin')
@section('title','Produk / Layanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah
    </a>
</div>
<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-3 d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari..." value="{{ request('search') }}" style="max-width:300px">
            <button class="btn btn-sm btn-secondary">Cari</button>
            @if(request('search'))<a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Nama</th><th>Kategori</th><th>Plafon</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($products as $p)
            <tr>
                <td>{{ $products->firstItem() + $loop->index }}</td>
                <td class="fw-semibold">{{ Str::limit($p->name,45) }}</td>
                <td><span class="badge bg-secondary">{{ $p->category ?? '-' }}</span></td>
                <td class="small">{{ $p->plafon ?? '-' }}</td>
                <td><span class="badge {{ $p->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    <a href="{{ route('admin.products.show', $p) }}" class="btn btn-sm btn-outline-info" title="Detail"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline"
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
        {{ $products->links() }}
    </div>
</div>
@endsection
