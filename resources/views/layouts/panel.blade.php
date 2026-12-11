@extends('layouts.base')

{{--
    Layout panel Admin & Kader (frame Figma 02/03): sidebar kiri, topbar sticky.
    Variabel opsional dari view anak: $crumbs = ['Label' => url|null, ...] (setelah "Admin"/"Kader").
    Menu Kader tidak pernah memuat aksi hapus; otorisasi tetap di backend (Policy + middleware role).
--}}
@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $area = $isAdmin ? 'admin' : 'kader';
    $nav = $isAdmin
        ? [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'layout-grid'],
            ['Data Posyandu', 'admin.posyandu.index', 'admin.posyandu.*', 'building-2'],
            ['Data Kader', 'admin.kader.index', 'admin.kader.*', 'users'],
            ['Jadwal Posyandu', 'admin.jadwal.index', 'admin.jadwal.*', 'calendar'],
            ['Informasi Layanan', 'admin.layanan.index', 'admin.layanan.*', 'heart'],
            ['Artikel Edukasi', 'admin.artikel.index', 'admin.artikel.*', 'book-open'],
            ['Pengaturan Akun', 'account.edit', 'account.*', 'settings'],
        ]
        : [
            ['Dashboard', 'kader.dashboard', 'kader.dashboard', 'layout-grid'],
            ['Jadwal Posyandu', 'kader.jadwal.index', 'kader.jadwal.*', 'calendar'],
            ['Informasi Layanan', 'kader.layanan.index', 'kader.layanan.*', 'heart'],
            ['Profil', 'account.edit', 'account.*', 'user'],
        ];
    $crumbs = $crumbs ?? [];
@endphp

@section('body_class', 'pc-panel')

@section('body')
    <aside id="pc-sidebar" class="pc-sidebar" aria-label="Navigasi panel">
        <div class="pc-sidebar__brand">
            <a href="{{ route($area.'.dashboard') }}" class="pc-brand">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="34" height="34">
                PosyanduCare
            </a>
        </div>
        <div class="pc-sidebar__body">
            <div class="pc-sidebar__role">
                @if ($isAdmin)
                    <strong>Admin</strong>
                    <small>Akses global · {{ $panelPosyanduTotal ?? 0 }} Posyandu</small>
                @else
                    <strong>Kader</strong>
                    <small>{{ $user->posyandu?->name ?? 'Belum ditugaskan' }}</small>
                @endif
            </div>
            <nav aria-label="Menu {{ $isAdmin ? 'Admin' : 'Kader' }}">
                <ul class="pc-sidebar__nav">
                    @foreach ($nav as [$label, $route, $pattern, $icon])
                        @php $active = request()->routeIs($pattern); @endphp
                        <li>
                            <a href="{{ route($route) }}" @class(['pc-nav-link', 'is-active' => $active]) @if ($active) aria-current="page" @endif>
                                <x-icon :name="$icon" size="20" /> {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <div class="pc-sidebar__foot">
                <a href="{{ route('public.home') }}" class="pc-nav-link"><x-icon name="house" size="20" /> Lihat situs publik</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="pc-nav-link is-logout"><x-icon name="log-out" size="20" /> Logout</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="pc-main">
        <header class="pc-topbar">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <button type="button" class="btn btn-icon d-lg-none" data-sidebar-toggle aria-controls="pc-sidebar" aria-expanded="false" aria-label="Buka menu">
                    <x-icon name="menu" size="22" />
                </button>
                <nav aria-label="Breadcrumb" class="pc-breadcrumb mb-0 d-none d-sm-flex">
                    <a href="{{ route($area.'.dashboard') }}">{{ $isAdmin ? 'Admin' : 'Kader' }}</a>
                    @foreach ($crumbs as $label => $url)
                        <x-icon name="chevron-right" size="14" />
                        @if ($url && ! $loop->last)
                            <a href="{{ $url }}">{{ $label }}</a>
                        @else
                            <span @if ($loop->last) aria-current="page" @endif>{{ $label }}</span>
                        @endif
                    @endforeach
                </nav>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="pc-topbar__date">
                    <strong>{{ today()->format('j') }}</strong>
                    <span class="d-none d-md-inline">{{ today()->translatedFormat('l, F Y') }}</span>
                </div>
                <a href="{{ route('account.edit') }}" class="pc-user-pill" aria-label="Akun: {{ $user->name }}">
                    <x-avatar :user="$user" />
                    <span class="d-none d-md-block">
                        <strong>{{ $user->name }}</strong>
                        <small>{{ $isAdmin ? 'Admin' : 'Kader · '.\Illuminate\Support\Str::after($user->posyandu?->name ?? '', 'Posyandu ') }}</small>
                    </span>
                </a>
            </div>
        </header>

        <main id="konten" class="pc-content">
            @if (session('status'))
                <div class="pc-callout is-success mb-4" role="status"><x-icon name="circle-check" size="20" /> <div>{{ session('status') }}</div></div>
            @endif
            @error('delete')
                <div class="pc-callout is-danger mb-4" role="alert"><x-icon name="circle-alert" size="20" /> <div>{{ $message }}</div></div>
            @enderror
            @yield('content')
        </main>
    </div>

    @yield('overlay')
@endsection
