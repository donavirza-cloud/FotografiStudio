<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Manajemen Jasa Fotografi')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #f5f3ff 0%, #f8fafc 40%, #fdf2f8 100%);
            min-height: 100vh;
        }
        .navbar-gradient {
            background: linear-gradient(90deg, #312e81 0%, #6d28d9 50%, #be185d 100%);
        }
        .card {
            border: none;
            border-radius: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(109, 40, 217, 0.12) !important;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #9333ea 55%, #ec4899 100%);
            color: #fff;
            border-radius: 1.25rem;
        }
        .stat-indigo { background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff; }
        .stat-emerald { background: linear-gradient(135deg, #059669, #10b981); color: #fff; }
        .stat-amber { background: linear-gradient(135deg, #d97706, #f59e0b); color: #fff; }
        .stat-rose { background: linear-gradient(135deg, #e11d48, #f43f5e); color: #fff; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-gradient shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-camera2"></i> Studio Foto Enterprise
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('home') }}"><i class="bi bi-grid"></i> Katalog Paket</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard ({{ ucfirst(auth()->user()->role?->slug ?? 'user') }})</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm fw-semibold text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-warning btn-sm fw-semibold text-dark" href="{{ route('register') }}">Daftar Klien</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger shadow-sm border-0">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
