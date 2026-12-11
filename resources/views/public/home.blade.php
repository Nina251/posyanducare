@extends('layouts.public')

@section('content')
    {{-- Hero: kalender bulan ini + jadwal terdekat --}}
    <section class="pc-hero">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6 pe-lg-5">
                    <h1 class="pc-display" style="font-size:clamp(2.75rem,5vw + 1rem,5.25rem);line-height:.98">Tandai tanggal Posyandu anak Anda bulan ini.</h1>
                    <p class="pc-lead mt-4 mb-4" style="max-width:34rem">Cari Posyandu terdekat di Kota Malang dan Kota Batu, lihat jadwal berikutnya, layanan yang tersedia, dan apa saja yang perlu dibawa.</p>
                    <form action="{{ route('public.posyandu.index') }}" method="get" class="pc-hero-search" role="search">
                        <label for="hero-search" class="visually-hidden">Nama atau kelurahan</label>
                        <div class="pc-input-icon">
                            <x-icon name="search" size="18" />
                            <input id="hero-search" type="search" name="search" class="form-control" placeholder="Nama atau kelurahan" maxlength="100">
                        </div>
                        <label for="hero-district" class="visually-hidden">Kecamatan</label>
                        <select id="hero-district" name="district" class="form-select">
                            <option value="">Semua kecamatan</option>
                            @foreach ($regions['districts'] as $district)
                                <option value="{{ $district }}">{{ $district }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary"><x-icon name="search" size="18" /> Cari Posyandu</button>
                    </form>
                    <div class="d-flex flex-wrap align-items-center gap-4 mt-4">
                        <a href="{{ route('public.layanan.index') }}" class="pc-link-arrow">Pelajari Layanan <x-icon name="arrow-right" size="16" /></a>
                        <span class="pc-meta small"><x-icon name="info" size="15" /> {{ $active_posyandu_count }} Posyandu aktif @if (config('posyanducare.demo_mode')) di data demonstrasi @endif</span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <x-calendar :weeks="$calendar" :month="$calendar_month" :elevated="true"
                        :prev-url="route('public.jadwal.index', ['month' => $calendar_month->subMonth()->format('Y-m'), 'view' => 'kalender'])"
                        :next-url="route('public.jadwal.index', ['month' => $calendar_month->addMonth()->format('Y-m'), 'view' => 'kalender'])" />
                    @if ($next_schedule)
                        <div class="pc-tear mt-3">
                            <div class="pc-tear__date">
                                <span class="pc-tear__day">{{ $next_schedule->date->day }}</span>
                                <span class="pc-tear__month">{{ $next_schedule->date->translatedFormat('M') }}</span>
                            </div>
                            <div class="pc-tear__body d-flex flex-column-reverse flex-sm-row justify-content-between align-items-start gap-2 gap-sm-3">
                                <div>
                                    <strong class="d-block mb-2" style="font-size:1.0625rem">{{ $next_schedule->posyandu->name }}</strong>
                                    <span class="pc-meta me-3 text-nowrap"><x-icon name="clock" size="16" /> {{ $next_schedule->timeRange() }} WIB</span>
                                    <span class="pc-meta"><x-icon name="map-pin" size="16" /> {{ $next_schedule->location }}</span>
                                </div>
                                <div><x-stamp :status="$next_schedule->status" /></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Semua Posyandu di satu kalender --}}
    <section class="pc-section is-ruled">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-6 pe-lg-5">
                    <div class="pc-photo" style="aspect-ratio:584/396">
                        <img src="{{ asset('images/kegiatan-penimbangan.jpg') }}" alt="Kader menimbang balita dengan dacin dan kain sarung di Posyandu" loading="lazy" width="1280" height="853">
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h2 class="pc-h1" style="font-size:clamp(2.25rem,2.5vw + 1rem,3rem)">Semua Posyandu<br>di satu kalender</h2>
                    <p class="pc-lead mt-3 mb-4">Selama ini informasi Posyandu tersebar di grup WhatsApp RT dan pengumuman balai warga. PosyanduCare mengumpulkannya: setiap jadwal dan layanan selalu tertulis bersama Posyandu yang menyelenggarakannya, dan diperbarui langsung oleh kader yang bertugas.</p>
                    <div class="pc-features">
                        @foreach (config('posyanducare.home_features') as $feature)
                            <div>
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['text'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Telusuri per kecamatan --}}
    <section class="pc-section is-alt">
        <div class="container">
            <div class="pc-section-head">
                <div>
                    <h2 class="pc-h1">Telusuri per kecamatan</h2>
                    <p class="pc-lead">Pilih kecamatan tempat Anda tinggal untuk melihat Posyandu di sekitarnya.</p>
                </div>
                <a href="{{ route('public.posyandu.index', ['view' => 'peta']) }}" class="btn btn-outline-ink"><x-icon name="map" size="18" /> Buka peta &amp; daftar</a>
            </div>
            @php($districtRows = $districts->flatten(1)->sortByDesc('total')->values())
            @if ($districtRows->isEmpty())
                <p class="pc-muted">Belum ada Posyandu aktif.</p>
            @else
                <div class="pc-district-list">
                    @foreach ($districtRows as $row)
                        <a href="{{ route('public.posyandu.index', ['district' => $row->district]) }}">
                            <span>
                                <span class="name">{{ $row->district }}</span>
                                <small>{{ $row->total }} Posyandu · {{ $row->city }}</small>
                            </span>
                            <x-icon name="arrow-right" size="22" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Posyandu pilihan bulan ini --}}
    <section class="pc-section is-ruled">
        <div class="container">
            <div class="pc-section-head">
                <div>
                    <h2 class="pc-h1">Posyandu pilihan bulan ini</h2>
                    <p class="pc-lead">Posyandu dengan jadwal terbit terdekat.</p>
                </div>
                <a href="{{ route('public.posyandu.index') }}" class="pc-link-arrow">Lihat semua Posyandu <x-icon name="arrow-right" size="16" /></a>
            </div>
            @if ($featured_posyandus->isEmpty())
                <p class="pc-muted">Belum ada Posyandu dengan jadwal terbit.</p>
            @else
                <div class="row g-3">
                    @foreach ($featured_posyandus as $posyandu)
                        <div class="col-md-6 col-lg-4"><x-posyandu-card :posyandu="$posyandu" /></div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Kegiatan dua minggu ke depan --}}
    <section class="pc-section is-alt">
        <div class="container">
            <div class="pc-section-head">
                <div>
                    <h2 class="pc-h1">Kegiatan dalam dua minggu ke depan</h2>
                    <p class="pc-lead">Setiap kegiatan tercantum bersama Posyandu penyelenggaranya.</p>
                </div>
                <a href="{{ route('public.jadwal.index') }}" class="btn btn-outline-ink"><x-icon name="calendar" size="18" /> Lihat semua jadwal</a>
            </div>
            @if ($upcoming_schedules->isEmpty())
                <div class="pc-schedule-list"><p class="py-4 mb-0 pc-muted">Belum ada kegiatan terbit dalam dua minggu ke depan.</p></div>
            @else
                <x-schedule-list :schedules="$upcoming_schedules" />
            @endif
        </div>
    </section>

    {{-- Layanan --}}
    <section class="pc-section is-ruled">
        <div class="container">
            <div class="pc-section-head">
                <div>
                    <h2 class="pc-h1">Layanan di Posyandu</h2>
                    <p class="pc-lead">Tidak semua Posyandu menyediakan layanan yang sama. Lihat di mana setiap layanan tersedia.</p>
                </div>
                <a href="{{ route('public.layanan.index') }}" class="pc-link-arrow">Semua layanan <x-icon name="arrow-right" size="16" /></a>
            </div>
            <div class="pc-service-grid">
                @forelse ($service_groups as $group)
                    <x-service-tile :group="$group" />
                @empty
                    <p class="p-4 mb-0 pc-muted">Belum ada layanan aktif.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Artikel --}}
    <section class="pc-section is-alt">
        <div class="container">
            <div class="pc-section-head">
                <div>
                    <h2 class="pc-h1">Bacaan singkat untuk orang tua</h2>
                    <p class="pc-lead">KMS, gizi, dan perkembangan balita, dengan sumber yang jelas.</p>
                </div>
                <a href="{{ route('public.artikel.index') }}" class="pc-link-arrow">Semua artikel <x-icon name="arrow-right" size="16" /></a>
            </div>
            <div class="row g-4">
                @forelse ($latest_articles as $article)
                    <div class="col-md-6 col-lg-4"><x-article-card :article="$article" /></div>
                @empty
                    <p class="pc-muted">Belum ada artikel terbit.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA checklist --}}
    <section class="pc-cta">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-7">
                    <h2 class="pc-h1" style="font-size:clamp(2.25rem,2.5vw + 1rem,3rem)">Berangkat ke Posyandu<br>tanpa ada yang tertinggal</h2>
                    <p class="pc-lead mt-3 mb-4" style="max-width:40rem">Checklist persiapan kunjungan bisa dicentang langsung di ponsel. Tidak perlu login, dan tidak menyimpan data kesehatan anak.</p>
                    <a href="{{ route('public.checklist') }}" class="btn btn-yellow"><x-icon name="list-checks" size="18" /> Buka checklist</a>
                </div>
                <div class="col-lg-4 offset-lg-1">
                    <ol>
                        @foreach (config('posyanducare.home_checklist') as $item)
                            <li><span class="num">{{ $loop->iteration }}</span><span><strong>{{ $item['title'] }}</strong><small>{{ $item['text'] }}</small></span></li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>
@endsection
