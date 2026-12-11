@extends('layouts.public')

@section('title', 'Cari Posyandu')

@php
    $mode = request()->query('view') === 'peta' ? 'peta' : 'daftar';
    $active = array_filter($filters, fn ($v) => $v !== null && $v !== '');
    $resetUrl = route('public.posyandu.index', $mode === 'peta' ? ['view' => 'peta'] : []);
@endphp

@section('content')
    <x-page-head title="Temukan Posyandu" lead="Cari berdasarkan nama, lalu persempit dengan wilayah, kecamatan, dan kelurahan." :crumbs="['Cari Posyandu' => null]" />

    <section class="pc-section" style="padding-top:4rem">
        <div class="container">
            <form method="get" action="{{ route('public.posyandu.index') }}" class="pc-filter mb-4" role="search">
                @if ($mode === 'peta')<input type="hidden" name="view" value="peta">@endif
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label for="f-search" class="form-label">Nama Posyandu</label>
                        <div class="pc-input-icon">
                            <x-icon name="search" size="18" />
                            <input id="f-search" type="search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Contoh: Melati, Mawar, Kenanga" maxlength="100">
                        </div>
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <label for="f-city" class="form-label">Wilayah</label>
                        <select id="f-city" name="city" class="form-select" data-autosubmit>
                            <option value="">Semua wilayah</option>
                            @foreach ($regions['cities'] as $city)
                                <option value="{{ $city }}" @selected($filters['city'] === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <label for="f-district" class="form-label">Kecamatan</label>
                        <select id="f-district" name="district" class="form-select" data-autosubmit>
                            <option value="">Semua kecamatan</option>
                            @foreach ($regions['districts'] as $district)
                                <option value="{{ $district }}" @selected($filters['district'] === $district)>{{ $district }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <label for="f-village" class="form-label">Kelurahan</label>
                        <select id="f-village" name="village" class="form-select" data-autosubmit>
                            <option value="">Semua kelurahan</option>
                            @foreach ($regions['villages'] as $village)
                                <option value="{{ $village }}" @selected($filters['village'] === $village)>{{ $village }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary d-lg-none flex-grow-1"><x-icon name="search" size="16" /> Cari</button>
                        <button type="submit" class="visually-hidden">Terapkan filter</button>
                        <a href="{{ $resetUrl }}" class="btn btn-outline-ink flex-grow-1"><x-icon name="rotate-ccw" size="16" /> Reset filter</a>
                    </div>
                </div>
            </form>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <p class="mb-0 fw-semibold" aria-live="polite">{{ $posyandus->total() }} Posyandu ditemukan @if (config('posyanducare.demo_mode'))(data demonstrasi)@endif</p>
                <div class="pc-toggle" role="group" aria-label="Mode tampilan">
                    <a href="{{ route('public.posyandu.index', $active) }}" @class(['is-active' => $mode === 'daftar']) @if ($mode === 'daftar') aria-current="page" @endif><x-icon name="list" size="16" /> Daftar</a>
                    <a href="{{ route('public.posyandu.index', $active + ['view' => 'peta']) }}" @class(['is-active' => $mode === 'peta']) @if ($mode === 'peta') aria-current="page" @endif><x-icon name="map" size="16" /> Peta</a>
                </div>
            </div>

            @if ($posyandus->total() === 0)
                <x-empty-state title="Posyandu tidak ditemukan" :reset-url="$resetUrl">
                    Coba periksa ejaan nama, atau hapus beberapa filter. Bisa juga cari berdasarkan nama kelurahan.
                </x-empty-state>
            @elseif ($mode === 'peta')
                @php
                    $points = $mapPoints->values()->map(fn ($p) => [
                        'name' => $p->name,
                        'lat' => (float) $p->latitude,
                        'lng' => (float) $p->longitude,
                    ]);
                @endphp
                <div class="pc-map-wrap">
                    <div class="pc-map" data-map="map-points" role="region" aria-label="Peta lokasi Posyandu"></div>
                    <script type="application/json" id="map-points">@json($points)</script>
                    <span class="pc-badge-demo pc-map-badge"><x-icon name="info" size="14" /> Lokasi berdasarkan koordinat yang dicatat Admin</span>
                    @foreach ($mapPoints->values() as $i => $posyandu)
                        <div class="pc-map-card" data-map-card="{{ $i }}" @if ($i > 0) hidden @endif>
                            <button type="button" class="btn-close pc-map-card__close" data-map-close aria-label="Tutup kartu"></button>
                            <x-posyandu-card :posyandu="$posyandu" />
                        </div>
                    @endforeach
                </div>
                @if ($mapPoints->count() < $posyandus->total())
                    <p class="small pc-muted mt-2 mb-0">{{ $posyandus->total() - $mapPoints->count() }} Posyandu belum memiliki koordinat sehingga hanya tampil di mode Daftar.</p>
                @endif
                <ol class="visually-hidden">
                    @foreach ($mapPoints->values() as $i => $posyandu)
                        <li><a href="{{ route('public.posyandu.show', $posyandu->slug) }}">{{ $i + 1 }}. {{ $posyandu->name }}</a></li>
                    @endforeach
                </ol>
            @else
                <div class="row g-3">
                    @foreach ($posyandus as $posyandu)
                        <div class="col-md-6 col-lg-4"><x-posyandu-card :posyandu="$posyandu" /></div>
                    @endforeach
                </div>
                <x-pagination :paginator="$posyandus" class="mt-4" />
            @endif
        </div>
    </section>
@endsection
