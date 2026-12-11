@extends('layouts.base')

@php
    // Pengelola yang sudah login diarahkan ke panelnya; pengunjung melihat tombol Masuk Pengelola.
    $panelUrl = auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('kader.dashboard')) : null;
    $nav = [
        ['label' => 'Beranda', 'route' => 'public.home', 'active' => 'public.home'],
        ['label' => 'Cari Posyandu', 'route' => 'public.posyandu.index', 'active' => 'public.posyandu.*'],
        ['label' => 'Jadwal', 'route' => 'public.jadwal.index', 'active' => 'public.jadwal.*'],
        ['label' => 'Layanan', 'route' => 'public.layanan.index', 'active' => 'public.layanan.*'],
        ['label' => 'Edukasi', 'route' => 'public.artikel.index', 'active' => 'public.artikel.*'],
        ['label' => 'Checklist', 'route' => 'public.checklist', 'active' => 'public.checklist'],
    ];
@endphp

@section('body')
    <header class="pc-navbar">
        <nav class="container" aria-label="Navigasi utama">
            <a href="{{ route('public.home') }}" class="pc-brand">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="34" height="34">
                PosyanduCare
            </a>
            <ul class="pc-navbar__links d-none d-lg-flex">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" @class(['pc-navbar__link', 'is-active' => request()->routeIs($item['active'])]) @if (request()->routeIs($item['active'])) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ $panelUrl ?? route('login') }}" class="btn btn-login d-none d-lg-inline-flex">
                    <x-icon :name="$panelUrl ? 'layout-grid' : 'lock'" size="16" /> {{ $panelUrl ? 'Dashboard' : 'Masuk Pengelola' }}
                </a>
                <button class="btn btn-menu d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu-publik" aria-controls="menu-publik">
                    <x-icon name="menu" size="18" /> Menu
                </button>
            </div>
        </nav>
    </header>

    <div class="offcanvas offcanvas-end pc-mobile-menu" tabindex="-1" id="menu-publik" aria-labelledby="menu-publik-judul">
        <div class="offcanvas-header">
            <span class="pc-brand" id="menu-publik-judul"><img src="{{ asset('images/logo.svg') }}" alt="" width="30" height="30"> PosyanduCare</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
        </div>
        <div class="offcanvas-body">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" @class(['menu-link', 'is-active' => request()->routeIs($item['active'])])>{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ $panelUrl ?? route('login') }}" class="btn btn-light w-100 mt-4"><x-icon :name="$panelUrl ? 'layout-grid' : 'lock'" size="16" /> {{ $panelUrl ? 'Dashboard' : 'Masuk Pengelola' }}</a>
        </div>
    </div>

    <main id="konten">
        @yield('content')
    </main>

    <footer class="pc-footer">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 pe-lg-5">
                    <a href="{{ route('public.home') }}" class="pc-brand mb-3"><img src="{{ asset('images/logo.svg') }}" alt="" width="32" height="32"> PosyanduCare</a>
                    <p class="mt-3 mb-0" style="line-height:1.6">Satu tempat untuk menemukan jadwal, lokasi, dan layanan Posyandu di Kota Malang dan Kota Batu. Informasi, bukan rekam medis.</p>
                </div>
                <div class="col-6 col-lg-2 offset-lg-0">
                    <h2>Informasi</h2>
                    <ul>
                        <li><a href="{{ route('public.posyandu.index') }}">Cari Posyandu</a></li>
                        <li><a href="{{ route('public.jadwal.index') }}">Jadwal kegiatan</a></li>
                        <li><a href="{{ route('public.layanan.index') }}">Layanan</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3 ps-lg-5">
                    <h2>Untuk keluarga</h2>
                    <ul>
                        <li><a href="{{ route('public.artikel.index') }}">Edukasi kesehatan</a></li>
                        <li><a href="{{ route('public.checklist') }}">Checklist kunjungan</a></li>
                        <li><a href="{{ route('public.artikel.index', ['category' => 'kms_tumbuh_kembang']) }}">Cara membaca KMS</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 ps-lg-5">
                    <h2>Kontak</h2>
                    <ul>
                        <li><a href="mailto:{{ config('posyanducare.contact_email') }}">{{ config('posyanducare.contact_email') }}</a></li>
                        <li><a href="{{ route('login') }}">Masuk Admin &amp; Kader</a></li>
                    </ul>
                </div>
            </div>
            <div class="pc-footer__bottom">
                <p>© {{ now()->year }} PosyanduCare.@if (config('posyanducare.demo_mode')) Seluruh nama Posyandu, jadwal, dan angka di prototipe ini adalah data demonstrasi.@endif</p>
                <p class="mb-0">{{ config('posyanducare.photo_credit') }}</p>
            </div>
        </div>
    </footer>
@endsection
