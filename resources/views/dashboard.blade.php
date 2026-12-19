@extends('layouts.app')

@section('title', 'Dashboard - Sistem Manajemen Jasa Fotografi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Dashboard {{ ucfirst($role) }}</h1>
        <small class="text-muted">Selamat datang, {{ $user->name }}</small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-indigo shadow-sm"><div class="card-body"><div class="small opacity-75"><i class="bi bi-journal-check"></i> Total Pemesanan</div><div class="fs-3 fw-bold">{{ $stats['total_bookings'] }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-emerald shadow-sm"><div class="card-body"><div class="small opacity-75"><i class="bi bi-camera"></i> Pesanan Aktif</div><div class="fs-3 fw-bold">{{ $stats['active_bookings'] }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-amber shadow-sm"><div class="card-body"><div class="small opacity-75"><i class="bi bi-hourglass-split"></i> Menunggu Persetujuan</div><div class="fs-3 fw-bold">{{ $stats['pending_approvals'] }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-rose shadow-sm"><div class="card-body"><div class="small opacity-75"><i class="bi bi-cash-coin"></i> Pendapatan Terverifikasi</div><div class="fs-4 fw-bold">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div></div></div>
    </div>
</div>

@if(in_array($role, ['klien', 'admin']))
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Buat Pemesanan Sesi Foto Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('bookings.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Paket Foto</label>
                <select name="package_id" class="form-select" required>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}">{{ $pkg->name }} (Rp {{ number_format($pkg->price, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Lokasi</label>
                <select name="location_id" class="form-select">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }} (+Rp {{ number_format($loc->extra_fee, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tanggal Sesi</label>
                <input type="date" name="shoot_date" class="form-control" min="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Jam</label>
                <input type="time" name="shoot_time" class="form-control" value="09:00" required>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Pesan</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Daftar Pemesanan Sesi Foto</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Klien</th>
                    <th>Paket</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td class="fw-bold">{{ $b->booking_code }}</td>
                        <td>{{ $b->client_name }}</td>
                        <td>{{ $b->package_name }}</td>
                        <td>{{ $b->shoot_date }} {{ $b->shoot_time }}</td>
                        <td>Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-info text-dark">{{ $b->status }}</span></td>
                        <td>
                            @if($b->status === 'menunggu_dp')
                                <form method="POST" action="{{ route('payments.store', $b->id) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="payment_type" value="dp">
                                    <input type="hidden" name="amount" value="{{ $b->dp_amount }}">
                                    <input type="hidden" name="method" value="transfer_bank">
                                    <button type="submit" class="btn btn-success btn-sm">Bayar DP</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada pemesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(in_array($role, ['admin', 'pemilik']))
<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Persetujuan Reschedule / Refund / Diskon</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($approvals as $ap)
                            <tr>
                                <td>{{ $ap->booking_code }}</td>
                                <td>{{ $ap->request_type }}</td>
                                <td><span class="badge bg-secondary">{{ $ap->status }}</span></td>
                                <td>
                                    @if($ap->status === 'menunggu')
                                        <form method="POST" action="{{ route('approvals.decide', $ap->id) }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="disetujui">
                                            <button class="btn btn-success btn-sm">Setujui</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-2">Tidak ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Jejak Audit Terbaru</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Pengguna</th><th>Aksi</th><th>Model</th><th>Waktu</th></tr></thead>
                    <tbody>
                        @forelse($auditLogs as $log)
                            <tr>
                                <td>{{ $log->user_name ?? 'Sistem' }}</td>
                                <td>{{ $log->action }}</td>
                                <td>{{ $log->model_type }} #{{ $log->model_id }}</td>
                                <td class="small text-muted">{{ $log->created_at }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-2">Belum ada log audit.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
