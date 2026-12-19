@extends('layouts.app')

@section('title', 'Masuk - Sistem Manajemen Jasa Fotografi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Masuk ke Sistem</h1>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
                <hr>
                <p class="small text-muted mb-1">Akun Demo (kata sandi: <code>password</code>):</p>
                <ul class="small text-muted mb-0">
                    <li><code>klien@studio.test</code> | <code>fotografer@studio.test</code></li>
                    <li><code>editor@studio.test</code> | <code>admin@studio.test</code> | <code>pemilik@studio.test</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
