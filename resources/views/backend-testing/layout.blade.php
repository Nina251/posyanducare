<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PosyanduCare') — PosyanduCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
{{-- TAMPILAN SEMENTARA untuk uji backend. Bukan desain final Figma. --}}
<div class="alert alert-warning rounded-0 mb-0 py-1 small text-center">Tampilan sementara (backend-testing) — bukan desain final.</div>
<nav class="navbar navbar-expand bg-success navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('public.home') }}">PosyanduCare</a>
        <ul class="navbar-nav me-auto flex-wrap">
            @auth
                @if (auth()->user()->isAdmin())
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.posyandu.index') }}">Posyandu</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.kader.index') }}">Kader</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.jadwal.index') }}">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.layanan.index') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.artikel.index') }}">Artikel</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('kader.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kader.jadwal.index') }}">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kader.layanan.index') }}">Layanan</a></li>
                @endif
                <li class="nav-item"><a class="nav-link" href="{{ route('account.edit') }}">Akun</a></li>
            @else
                <li class="nav-item"><a class="nav-link" href="{{ route('public.posyandu.index') }}">Cari Posyandu</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.jadwal.index') }}">Jadwal</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.layanan.index') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.artikel.index') }}">Edukasi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.checklist') }}">Checklist</a></li>
            @endauth
        </ul>
        @auth
            <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-2">
                @csrf
                <span class="text-white small">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
                <button class="btn btn-sm btn-light">Keluar</button>
            </form>
        @else
            <a class="btn btn-sm btn-light" href="{{ route('login') }}">Masuk Pengelola</a>
        @endauth
    </div>
</nav>
<main class="container py-4">
    @include('backend-testing.partials.flash')
    @yield('content')
</main>
<footer class="container small text-muted pb-4">Kontak: {{ config('posyanducare.contact_email') }}</footer>
@stack('scripts')
</body>
</html>
