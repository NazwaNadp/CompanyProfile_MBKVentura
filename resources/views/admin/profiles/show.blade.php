@extends('layouts.admin')
@section('title','Detail Profil')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between">
        <h6 class="mb-0 fw-bold">Detail Profil Perusahaan</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.profiles.edit', $profile) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <span class="badge bg-info text-dark mb-2">{{ $profile->section }}</span>
        <h4 class="fw-bold">{{ $profile->title }}</h4>
        <div class="text-muted">{!! nl2br(e($profile->content)) !!}</div>
        @if($profile->image)<div class="mt-3"><img src="{{ $profile->imageUrl() }}" class="img-fluid rounded" style="max-height:250px;"></div>@endif
    </div>
</div>
@endsection
