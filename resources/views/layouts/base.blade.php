<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Jadwal, lokasi, dan layanan Posyandu di Kota Malang dan Kota Batu dalam satu kalender.')">
    <title>@hasSection('title')@yield('title') — PosyanduCare @else PosyanduCare — Kalender Posyandu Warga @endif</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <meta name="theme-color" content="#0F6B4A">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="@yield('body_class')">
    <a href="#konten" class="skip-link visually-hidden-focusable">Lewati ke konten</a>
    @yield('body')
    @stack('scripts')
</body>
</html>
