@extends('layouts.panel')
@section('title', 'Dashboard Admin')

@php
    $crumbs = ['Dashboard' => null];
    $user = auth()->user();
    $hour = now()->hour;
    $greeting = match (true) { $hour < 11 => 'pagi', $hour < 15 => 'siang', $hour < 18 => 'sore', default => 'malam' };
    $firstName = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();
    $demo = config('posyanducare.demo_mode');
    $chartColors = ['#0F6B4A', '#3E8D6D', '#5FA587', '#7FB79E'];
    $maxPerDistrict = collect($per_district)->flatten(1)->max('total') ?? 0;
@endphp

@section('content')
    <section class="pc-card is-ink pc-greeting mb-4" aria-labelledby="sapaan">
        <div>
            <h1 id="sapaan" class="pc-h1 mb-2">Selamat {{ $greeting }}, {{ $firstName }}.</h1>
            <p class="mb-0" style="max-width: 36rem">
                Ringkasan data seluruh Posyandu yang terdaftar. Ada <strong>{{ $schedule['next_seven_days'] }} kegiatan</strong> dalam tujuh hari ke depan.
            </p>
            <div class="pc-greeting__meta">
                <span class="d-inline-flex align-items-center gap-1"><x-icon name="user" size="16" /> {{ $user->email }}</span>
                <span class="d-inline-flex align-items-center gap-1"><x-icon name="shield" size="16" /> Peran: Admin (akses global)</span>
                <span class="d-inline-flex align-items-center gap-1"><x-icon name="clock" size="16" /> Login terakhir: {{ $user->last_login_at?->translatedFormat('j M Y, H.i') ?? 'baru pertama kali' }}</span>
            </div>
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

    <div class="row g-3 mb-4" id="stats">
        @foreach ([
            ['Total Posyandu', 'building-2', $posyandu['total'], $posyandu['active'].' aktif · '.$posyandu['inactive'].' nonaktif', 'posyandu-active'],
            ['Total Kader', 'users', $kader['total'], $kader['active'].' akun aktif', 'kader-active'],
            ['Total Jadwal', 'calendar', $schedule['total'], $schedule['upcoming'].' akan datang', 'schedule-upcoming'],
            ['Total Artikel', 'book-open', $article['total'], $article['published'].' terbit · '.$article['draft'].' draf', 'article-published'],
        ] as [$label, $icon, $value, $note, $key])
            <div class="col-6 col-xl-3">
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
            <section class="pc-card mb-4" aria-labelledby="grafik-kecamatan">
                <div class="pc-card__head">
                    <h2 id="grafik-kecamatan">Jumlah Posyandu per kecamatan</h2>
                    @if ($demo)<span class="pc-badge-demo">Data demonstrasi</span>@endif
                </div>
                <div class="pc-card__body">
                    @forelse (collect($per_district)->sortByDesc(fn ($group) => $group->sum('total')) as $city => $rows)
                        @php
                            $chartData = json_encode([
                                'labels' => $rows->pluck('district')->values(),
                                'values' => $rows->pluck('total')->values(),
                                'color' => $chartColors[$loop->index % count($chartColors)],
                                'max' => $maxPerDistrict,
                            ]);
                        @endphp
                        <div class="pc-chart-group">
                            <p class="pc-eyebrow mb-2">{{ $city }}</p>
                            <div style="height: {{ max(1, $rows->count()) * 34 + 44 }}px; position: relative">
                                <canvas data-district-chart="{{ $chartData }}" role="img" aria-label="Jumlah Posyandu aktif per kecamatan di {{ $city }}"></canvas>
                            </div>
                            {{-- Alternatif teks untuk pembaca layar & tanpa JavaScript. --}}
                            <ul class="visually-hidden">
                                @foreach ($rows as $row)<li>{{ $row->district }}: {{ $row->total }} Posyandu</li>@endforeach
                            </ul>
                        </div>
                    @empty
                        <p class="text-body-secondary mb-0">Belum ada Posyandu aktif.</p>
                    @endforelse
                </div>
            </section>

            <section class="pc-card" aria-labelledby="jadwal-mendatang">
                <div class="pc-card__head">
                    <h2 id="jadwal-mendatang">Jadwal mendatang</h2>
                    <a href="{{ route('admin.jadwal.index') }}" class="pc-link-arrow">Kelola jadwal <x-icon name="arrow-right" size="16" /></a>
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
                                    <td>
                                        <a href="{{ route('admin.jadwal.show', $s) }}" class="cell-title text-reset">{{ $s->title }}</a>
                                        <span class="cell-sub">{{ $s->posyandu->name }}</span>
                                    </td>
                                    <td class="text-nowrap">{{ $s->timeRange() }} WIB</td>
                                    <td>
                                        <x-stamp :status="$s->status" />
                                        @if ($s->publication_status === \App\Enums\PublicationStatus::Draft)
                                            <span class="pc-dot is-off d-block mt-1 small">Draf</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-body-secondary">Tidak ada jadwal mendatang.</td></tr>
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
                    <a href="{{ route('admin.posyandu.create') }}" class="btn btn-primary"><x-icon name="building-2" size="18" /> Tambah Posyandu</a>
                    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-outline-ink"><x-icon name="calendar-plus" size="18" /> Tambah Jadwal</a>
                    <a href="{{ route('admin.kader.create') }}" class="btn btn-outline-ink"><x-icon name="users" size="18" /> Tambah Kader</a>
                    <a href="{{ route('admin.artikel.create') }}" class="btn btn-outline-ink"><x-icon name="book-open" size="18" /> Tulis Artikel</a>
                </div>
            </section>

            <section class="pc-card" aria-labelledby="aktivitas">
                <div class="pc-card__head"><h2 id="aktivitas">Aktivitas pengelolaan terbaru</h2></div>
                @include('panel.partials.activities', ['activities' => $activities])
            </section>
        </div>
    </div>
@endsection
