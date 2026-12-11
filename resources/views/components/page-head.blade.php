@props(['title', 'lead' => null, 'crumbs' => [], 'aside' => null])
{{-- Header halaman publik: breadcrumb, judul Display, deskripsi, dan tanggal hari ini (motif kalender). --}}
<section class="pc-page-head">
    <div class="container">
        @if ($crumbs)
            <nav class="pc-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('public.home') }}">Beranda</a>
                @foreach ($crumbs as $label => $url)
                    <x-icon name="chevron-right" size="14" />
                    @if ($url)
                        <a href="{{ $url }}">{{ $label }}</a>
                    @else
                        <span aria-current="page">{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <div class="pc-page-head__row">
            <div>
                <h1 class="pc-display">{{ $title }}</h1>
                @if ($lead)
                    <p class="pc-lead pc-page-head__lead">{{ $lead }}</p>
                @endif
                {{ $slot }}
            </div>
            @if ($aside)
                {{ $aside }}
            @else
                <div class="pc-page-head__today d-none d-md-block" title="Hari ini, {{ now()->translatedFormat('l, j F Y') }}">
                    <span class="visually-hidden">Hari ini tanggal </span>{{ now()->day }}
                </div>
            @endif
        </div>
    </div>
</section>
