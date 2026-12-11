@extends('layouts.public')

@section('title', $posyandu->name)
@section('description', \Illuminate\Support\Str::limit($posyandu->description, 155))

@php
    $next = $upcoming->firstWhere('status', \App\Enums\ScheduleStatus::Upcoming);
    $photo = $posyandu->photo_path ? \App\Support\ImageStorage::url($posyandu->photo_path) : asset('images/kegiatan-penimbangan.jpg');
@endphp

@section('content')
    <x-page-head :title="$posyandu->name" :crumbs="['Cari Posyandu' => route('public.posyandu.index'), $posyandu->name => null]">
        <p class="pc-lead mt-3 mb-3">Kelurahan {{ $posyandu->village }}, Kecamatan {{ $posyandu->district }}, {{ $posyandu->city }}</p>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <x-stamp status="active" style="transform:none" />
            <a href="{{ route('public.posyandu.index') }}" class="pc-link-arrow small"><x-icon name="arrow-left" size="16" /> Kembali ke daftar Posyandu</a>
        </div>
        <x-slot:aside>
            @if ($next)
                <div class="pc-page-head__today d-none d-md-block" title="Kegiatan berikutnya: {{ $next->date->translatedFormat('l, j F Y') }}">
                    <span class="visually-hidden">Kegiatan berikutnya tanggal </span>{{ $next->date->day }}
                </div>
            @endif
        </x-slot:aside>
    </x-page-head>

    <nav class="bg-paper border-bottom border-ink" aria-label="Bagian halaman">
        <div class="container">
            <div class="pc-tabs border-0">
                <a href="#ringkasan" class="is-active px-3">Ringkasan</a>
                <a href="#jadwal">Jadwal</a>
                <a href="#layanan">Layanan</a>
                <a href="#kegiatan">Kegiatan</a>
            </div>
        </div>
    </nav>

    <section class="pc-section" id="ringkasan" style="padding-top:4rem">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 pe-lg-4">
                    <div class="pc-photo" style="aspect-ratio:628/472">
                        <img src="{{ $photo }}" alt="{{ $posyandu->photo_path ? 'Foto '.$posyandu->name : 'Ilustrasi kegiatan penimbangan di Posyandu' }}" width="1280" height="853">
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-4">
                    @if ($next)
                        <div class="pc-tear mb-4">
                            <div class="pc-tear__date">
                                <span class="pc-tear__day">{{ $next->date->day }}</span>
                                <span class="pc-tear__month">{{ $next->date->translatedFormat('M') }}</span>
                            </div>
                            <div class="pc-tear__body">
                                <strong class="d-block mb-1" style="font-size:1.0625rem">{{ $next->date->translatedFormat('l, j F Y') }}</strong>
                                <span class="pc-meta me-3"><x-icon name="clock" size="16" /> {{ $next->timeRange() }} WIB</span>
                                <span class="pc-meta">{{ $next->title }}</span>
                            </div>
                        </div>
                    @else
                        <div class="pc-callout is-lock mb-4"><x-icon name="calendar" size="18" /><span>Belum ada jadwal kegiatan yang terbit untuk Posyandu ini.</span></div>
                    @endif
                    <p class="pc-body mb-4">{{ $posyandu->description }}</p>
                    <table class="pc-kv mb-4">
                        <tr><th scope="row">Lokasi kegiatan</th><td>{{ $posyandu->activity_location }}</td></tr>
                        <tr><th scope="row">Alamat</th><td>{{ $posyandu->address }}</td></tr>
                        <tr><th scope="row">Wilayah</th><td>Kec. {{ $posyandu->district }}, {{ $posyandu->city }}, {{ $posyandu->province }}</td></tr>
                        @if ($posyandu->contact_email)
                            <tr><th scope="row">Kontak</th><td><a href="mailto:{{ $posyandu->contact_email }}" class="text-green text-decoration-underline">{{ $posyandu->contact_email }}</a></td></tr>
                        @endif
                    </table>
                    <a href="{{ route('public.checklist') }}" class="btn btn-primary"><x-icon name="list-checks" size="18" /> Siapkan checklist kunjungan</a>
                </div>
            </div>
        </div>
    </section>

    <section class="pc-section is-alt" id="jadwal">
        <div class="container">
            <div class="pc-section-head">
                <div>
                    <h2 class="pc-h1">Jadwal kegiatan</h2>
                    <p class="pc-lead">Jadwal diperbarui oleh kader {{ $posyandu->name }}.</p>
                </div>
            </div>
            @if ($upcoming->isEmpty())
                <div class="pc-schedule-list"><p class="py-4 mb-0 pc-muted">Belum ada jadwal mendatang yang terbit.</p></div>
            @else
                <x-schedule-list :schedules="$upcoming->each->setRelation('posyandu', $posyandu)" :today-divider="false" />
            @endif

            <h3 class="pc-h3 mt-5 mb-3" id="kegiatan">Kegiatan sebelumnya</h3>
            @if ($past->isEmpty())
                <div class="pc-schedule-list"><p class="py-4 mb-0 pc-muted">Belum ada kegiatan sebelumnya yang tercatat.</p></div>
            @else
                <x-schedule-list :schedules="$past->each->setRelation('posyandu', $posyandu)" :today-divider="false" />
            @endif
        </div>
    </section>

    <section class="pc-section is-ruled" id="layanan">
        <div class="container">
            <div class="pc-section-head">
                <div>
                    <h2 class="pc-h1">Layanan di Posyandu ini</h2>
                    <p class="pc-lead">{{ $services->count() }} layanan tersedia. Lihat halaman Layanan untuk persiapannya.</p>
                </div>
            </div>
            <div class="pc-service-grid">
                @forelse ($services as $service)
                    <article class="pc-service">
                        <span class="pc-service__icon"><x-icon :name="\App\Support\ServiceIcon::for($service->name, $service->category)" size="20" /></span>
                        <h3 class="pc-service__title">{{ $service->name }}</h3>
                        <p class="pc-service__desc">{{ $service->description }}</p>
                        @if ($service->preparation)
                            <p class="pc-service__desc"><strong>Persiapan:</strong> {{ $service->preparation }}</p>
                        @endif
                        <div class="pc-service__avail">{{ $service->category->label() }}</div>
                    </article>
                @empty
                    <p class="p-4 mb-0 pc-muted">Belum ada layanan aktif yang tercatat.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pc-section is-alt">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8 pe-lg-5">
                    <h2 class="pc-h1 mb-4">Alur kegiatan di hari Posyandu</h2>
                    <ol class="pc-steps">
                        @foreach (config('posyanducare.posyandu_flow') as $step)
                            <li><span><strong>{{ $step['title'] }}</strong><span>{{ $step['text'] }}</span></span></li>
                        @endforeach
                    </ol>
                </div>
                <div class="col-lg-4">
                    @if ($posyandu->additional_info)
                        <div class="pc-callout is-yellow mb-3"><x-icon name="info" size="18" /><span><strong>Info tambahan.</strong> {{ $posyandu->additional_info }}</span></div>
                    @endif
                    <div class="pc-callout is-warning" style="border-color:var(--pc-ink)"><x-icon name="shield-check" size="18" /><span>PosyanduCare hanya menampilkan informasi kegiatan. Hasil penimbangan dan imunisasi anak tetap dicatat di Buku KIA oleh kader dan petugas.</span></div>
                </div>
            </div>
        </div>
    </section>
@endsection
