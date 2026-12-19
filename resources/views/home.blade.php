@extends('layouts.app')

@section('title', 'Katalog Paket - Sistem Manajemen Jasa Fotografi')

@section('content')
<div class="p-4 p-md-5 mb-4 hero-gradient shadow">
    <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill fw-semibold">
        <i class="bi bi-stars"></i> Studio Fotografi Profesional
    </span>
    <h1 class="display-6 fw-bold">Sistem Manajemen Jasa Fotografi</h1>
    <p class="lead opacity-90 mb-3">Platform enterprise untuk pemesanan sesi foto, penjadwalan fotografer, pembayaran DP/pelunasan, editing, hingga pengiriman hasil foto ke klien.</p>
    <div class="d-flex flex-wrap gap-2">
        @php $badgeColors = ['bg-light text-primary', 'bg-warning text-dark', 'bg-info text-dark', 'bg-success text-white']; @endphp
        @foreach($categories as $idx => $cat)
            <span class="badge {{ $badgeColors[$idx % count($badgeColors)] }} fs-6 px-3 py-2 rounded-pill">{{ $cat->name }}</span>
        @endforeach
    </div>
</div>

<h2 class="h4 fw-bold mb-3 text-dark"><i class="bi bi-camera-reels text-primary"></i> Paket Foto Tersedia</h2>
<div class="row g-4">
    @php $accents = ['#4f46e5', '#059669', '#d97706', '#e11d48']; @endphp
    @foreach($packages as $idx => $pkg)
        <div class="col-md-6 col-lg-3">
            <div class="card card-hover h-100 shadow-sm overflow-hidden" style="border-top: 5px solid {{ $accents[$idx % count($accents)] }};">
                @if(!empty($pkg->image_url))
                    <img src="{{ $pkg->image_url }}" class="card-img-top" alt="{{ $pkg->name }}" style="height: 180px; object-fit: cover;">
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge align-self-start mb-2 text-white" style="background-color: {{ $accents[$idx % count($accents)] }};">{{ $pkg->category_name }}</span>
                    <h3 class="h5 card-title fw-bold">{{ $pkg->name }}</h3>
                    <p class="card-text text-muted small flex-grow-1">{{ $pkg->description }}</p>
                    <ul class="list-unstyled small mb-3 text-secondary">
                        <li><i class="bi bi-clock text-primary"></i> Durasi: {{ $pkg->duration_minutes }} menit</li>
                        <li><i class="bi bi-images text-success"></i> Kuota Foto: {{ $pkg->photo_quota }} foto</li>
                        <li><i class="bi bi-wallet2 text-warning"></i> DP Minimal: {{ $pkg->dp_percentage }}%</li>
                    </ul>
                    <div class="fw-bold fs-5 mb-3" style="color: {{ $accents[$idx % count($accents)] }};">Rp {{ number_format($pkg->price, 0, ',', '.') }}</div>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm w-100 fw-semibold">Pesan di Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100 fw-semibold">Masuk untuk Memesan</a>
                    @endauth
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
