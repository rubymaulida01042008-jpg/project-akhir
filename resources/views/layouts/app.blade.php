<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - SIKAP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/sikap.css') }}" rel="stylesheet">
</head>
<body class="app-body">

<header class="app-header">
    <div class="container d-flex align-items-center gap-3 py-2">
        <button class="menu-toggle" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#mainMenu" aria-controls="mainMenu" aria-label="Buka menu">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <a href="{{ route('dashboard') }}" class="brand">SIKAP</a>
        <span class="brand-sub d-none d-lg-inline">Sistem Informasi Kedisiplinan dan Administrasi Peserta Didik</span>
        <div class="header-user d-none d-sm-block">
            <div class="fw-semibold">{{ auth()->user()->name }}</div>
            <small>{{ auth()->user()->role_label }}</small>
        </div>
    </div>
</header>

<div class="offcanvas offcanvas-start sikap-menu" tabindex="-1" id="mainMenu" aria-labelledby="mainMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-bold" id="mainMenuLabel">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <nav class="flex-grow-1">
            @include('layouts._menu')
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="pt-3">
            @csrf
            <button type="submit" class="btn btn-light w-100 fw-semibold">Keluar</button>
        </form>
    </div>
</div>

<main class="app-main">
    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="app-footer">
    SIKAP &copy; {{ date('Y') }} - Sistem Informasi Kedisiplinan dan Administrasi Peserta Didik
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>