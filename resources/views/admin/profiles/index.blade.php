@extends('layouts.admin')
@section('title','Profil Perusahaan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.profiles.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah
    </a>
</div>
<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-3 d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari..." value="{{ request('search') }}" style="max-width:300px">
            <button class="btn btn-sm btn-secondary">Cari</button>
            @if(request('search'))<a href="{{ route('admin.profiles.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>#</th><th>Bagian</th><th>Judul</th><th>Urutan</th><th>Aksi</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($profiles as $profile)
            <tr>
                <td>{{ $profiles->firstItem() + $loop->index }}</td>
                <td><span class="badge bg-info text-dark">{{ $profile->section }}</span></td>
                <td class="fw-semibold">{{ Str::limit($profile->title,45) }}</td>
                <td>{{ $profile->order }}</td>
                <td>
                    <a href="{{ route('admin.profiles.show', $profile) }}" class="btn btn-sm btn-outline-info" title="Detail"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.profiles.edit', $profile) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.profiles.destroy', $profile) }}" class="d-inline"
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
        {{ $profiles->links() }}
    </div>
</div>
@endsection
