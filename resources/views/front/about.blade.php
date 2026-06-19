@extends('layouts.front')
@section('title','Tentang Kami')
@section('content')
<div class="py-5 bg-light">
    <div class="container">
        <h1 class="section-title mb-2">Tentang MBK Ventura</h1>
        <p class="text-muted">PT Mitra Bisnis Keluarga Ventura</p>
    </div>
</div>
<div class="container py-5">
    @forelse($profiles as $profile)
    <div class="card mb-4">
        <div class="card-body p-4">
            <span class="badge bg-primary mb-2">{{ $profile->section }}</span>
            <h4 class="fw-bold">{{ $profile->title }}</h4>
            <div class="text-muted">{!! nl2br(e($profile->content)) !!}</div>
        </div>
    </div>
    @empty
    <p class="text-muted">Data profil belum tersedia.</p>
    @endforelse
</div>
@endsection
