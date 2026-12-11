@extends('layouts.panel')
@section('title', 'Dashboard Kader')

@php
    $crumbs = ['Dashboard' => null];
    $user = auth()->user();
    $hour = now()->hour;
    $greeting = match (true) { $hour < 11 => 'pagi', $hour < 15 => 'siang', $hour < 18 => 'sore', default => 'malam' };
    $firstName = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();
    $demo = config('posyanducare.demo_mode');
@endphp

@section('content')
    <section class="pc-card is-ink pc-greeting mb-4" aria-labelledby="sapaan">
        <div>
            <h1 id="sapaan" class="pc-h1 mb-2">Selamat {{ $greeting }}, {{ $firstName }}.</h1>
            <p class="mb-3">
                @if ($next_schedule)
                    Kegiatan berikutnya: <strong>{{ $next_schedule->title }}</strong>, {{ $next_schedule->date->translatedFormat('l, j F Y') }}.
                @else
                    Belum ada kegiatan mendatang. <a href="{{ route('kader.jadwal.create') }}">Tambah jadwal</a> agar warga tahu kapan Posyandu buka.
                @endif
            </p>
            @if ($posyandu)
                <div class="pc-assigned-box">
                    <span class="pc-assigned-box__icon"><x-icon name="building-2" size="22" /></span>
                    <div>
                        <small>Posyandu tempat bertugas</small>
                        <strong data-stat="posyandu-name">{{ $posyandu->name }}</strong>
                        <span>{{ $posyandu->activity_location }} · Kel. {{ $posyandu->village }}, Kec. {{ $posyandu->district }}</span>
                    </div>
                </div>
            @endif
        </div>
        <div class="pc-greeting__date" aria-label="Hari ini {{ today()->translatedFormat('l, j F Y') }}">
            <strong>{{ today()->format('j') }}</strong>
            <span>{{ today()->translatedFormat('F Y') }}</span>
            <small>{{ today()->translatedFormat('l') }}</small>
        </div>
    </section>

    @if ($demo)
        <div class="text-end mb-2"><span class="pc-badge-demo">Data demonstrasi</span></div>
    @endif

    <div class="row g-3 mb-4">
        @foreach ([
            ['Total jadwal', 'calendar', $schedule['total'], 'Seluruh jadwal Posyandu ini', 'schedule-total'],
            ['Jadwal mendatang', 'clock', $schedule['upcoming'], $schedule['upcoming_draft'].' masih draf', 'schedule-upcoming'],
            ['Total layanan', 'heart', $service['total'], $service['active'].' aktif', 'service-total'],
        ] as [$label, $icon, $value, $note, $key])
            <div class="col-6 col-md-4">
                <div class="pc-card pc-stat" data-stat="{{ $key }}">
                    <div class="pc-stat__label">{{ $label }} <x-icon :name="$icon" size="20" /></div>
                    <div class="pc-stat__value">{{ $value }}</div>
                    <div class="pc-stat__note">{{ $note }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="pc-card" aria-labelledby="jadwal-mendatang">
                <div class="pc-card__head">
                    <h2 id="jadwal-mendatang">Jadwal mendatang {{ $posyandu?->name }}</h2>
                    <a href="{{ route('kader.jadwal.index') }}" class="pc-link-arrow">Kelola jadwal <x-icon name="arrow-right" size="16" /></a>
                </div>
                <div class="pc-table-wrap">
                    <table class="pc-table">
                        <thead>
                            <tr><th scope="col">Tanggal</th><th scope="col">Kegiatan</th><th scope="col">Jam</th><th scope="col">Status</th></tr>
                        </thead>
                        <tbody>
                            <tr class="row-today"><td colspan="4">Hari ini · {{ today()->translatedFormat('l, j F Y') }}</td></tr>
                            @forelse ($upcoming as $s)
                                <tr>
                                    <td><x-panel.date-cell :date="$s->date" /></td>
                                    <td><a href="{{ route('kader.jadwal.show', $s) }}" class="cell-title text-reset">{{ $s->title }}</a></td>
                                    <td class="text-nowrap">{{ $s->timeRange() }} WIB</td>
                                    <td>
                                        @if ($s->publication_status === \App\Enums\PublicationStatus::Draft)
                                            <x-stamp :status="$s->publication_status" />
                                        @else
                                            <x-stamp :status="$s->status" />
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-body-secondary">Belum ada jadwal mendatang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="pc-card mb-4" aria-labelledby="aksi-cepat">
                <div class="pc-card__head"><h2 id="aksi-cepat">Aksi cepat</h2></div>
                <div class="pc-card__body pc-quick">
                    <a href="{{ route('kader.jadwal.create') }}" class="btn btn-primary"><x-icon name="calendar-plus" size="18" /> Tambah Jadwal</a>
                    <a href="{{ route('kader.layanan.create') }}" class="btn btn-outline-ink"><x-icon name="plus" size="18" /> Tambah Layanan</a>
                    @if ($posyandu?->is_active)
                        <a href="{{ route('public.posyandu.show', $posyandu->slug) }}" class="btn btn-link text-reset text-decoration-none fw-semibold"><x-icon name="eye" size="18" /> Lihat halaman publik</a>
                    @endif
                </div>
            </section>

            <section class="pc-card" aria-labelledby="aktivitas">
                <div class="pc-card__head"><h2 id="aktivitas">Aktivitas terakhir</h2></div>
                @include('panel.partials.activities', ['activities' => $activities])
            </section>
        </div>
    </div>
@endsection
