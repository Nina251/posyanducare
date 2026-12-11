@extends('layouts.public')

@section('title', 'Jadwal Posyandu')

@php
    $mode = request()->query('view') === 'kalender' ? 'kalender' : 'daftar';
    $base = array_filter(array_merge($filters, ['month' => $month->format('Y-m')]), fn ($v) => $v !== null && $v !== '');
    $statuses = ['' => 'Semua status'] + collect(\App\Enums\ScheduleStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all();
    $months = collect(range(-3, 6))->map(fn ($i) => \Carbon\CarbonImmutable::today()->startOfMonth()->addMonths($i));
    if (! $months->contains(fn ($m) => $m->equalTo($month))) {
        $months->push($month);
        $months = $months->sort()->values();
    }
@endphp

@section('content')
    <x-page-head title="Jadwal Posyandu" lead="Semua kegiatan dari berbagai Posyandu. Setiap jadwal tertulis bersama Posyandu penyelenggaranya." :crumbs="['Jadwal' => null]" />

    <section class="pc-section" style="padding-top:4rem">
        <div class="container">
            <form method="get" action="{{ route('public.jadwal.index') }}" class="pc-filter mb-4" role="search">
                @if ($mode === 'kalender')<input type="hidden" name="view" value="kalender">@endif
                @if ($filters['status'])<input type="hidden" name="status" value="{{ $filters['status'] }}">@endif
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label for="f-search" class="form-label">Cari Posyandu atau kegiatan</label>
                        <div class="pc-input-icon">
                            <x-icon name="search" size="18" />
                            <input id="f-search" type="search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Contoh: imunisasi, Melati" maxlength="100">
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
                        <label for="f-month" class="form-label">Bulan</label>
                        <select id="f-month" name="month" class="form-select" data-autosubmit>
                            @foreach ($months as $m)
                                <option value="{{ $m->format('Y-m') }}" @selected($m->equalTo($month))>{{ $m->translatedFormat('F Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4 col-lg-3">
                        <label for="f-posyandu" class="form-label">Posyandu</label>
                        <select id="f-posyandu" name="posyandu_id" class="form-select" data-autosubmit>
                            <option value="">Semua Posyandu</option>
                            @foreach ($posyanduOptions as $option)
                                <option value="{{ $option->id }}" @selected((string) $filters['posyandu_id'] === (string) $option->id)>{{ $option->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-1 d-flex gap-2">
                        <button type="submit" class="btn btn-primary d-lg-none flex-grow-1"><x-icon name="search" size="16" /> Cari</button>
                        <button type="submit" class="visually-hidden">Terapkan filter</button>
                        <a href="{{ route('public.jadwal.index', $mode === 'kalender' ? ['view' => 'kalender'] : []) }}" class="btn btn-outline-ink flex-grow-1 px-2"><x-icon name="rotate-ccw" size="16" /> Reset</a>
                    </div>
                </div>
            </form>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <nav class="pc-pills" aria-label="Status kegiatan">
                    @foreach ($statuses as $value => $label)
                        @php($active = (string) ($filters['status'] ?? '') === (string) $value)
                        <a href="{{ route('public.jadwal.index', array_filter(array_merge($base, ['status' => $value, 'view' => $mode === 'kalender' ? 'kalender' : null]))) }}"
                           @class(['pc-pill', 'is-active' => $active]) @if ($active) aria-current="true" @endif style="font-size:.8125rem;padding:.35rem .8rem">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="pc-toggle" role="group" aria-label="Mode tampilan">
                    <a href="{{ route('public.jadwal.index', $base) }}" @class(['is-active' => $mode === 'daftar'])><x-icon name="list" size="16" /> Daftar</a>
                    <a href="{{ route('public.jadwal.index', $base + ['view' => 'kalender']) }}" @class(['is-active' => $mode === 'kalender'])><x-icon name="calendar" size="16" /> Kalender</a>
                </div>
            </div>

            <p class="fw-semibold small mb-3" aria-live="polite">{{ $schedules->count() }} kegiatan pada {{ $month->translatedFormat('F Y') }}</p>

            @if ($mode === 'kalender')
                <x-calendar :weeks="$calendar" :month="$month" :link-days="true" legend="Ada kegiatan, ketuk tanggal"
                    :day-url="route('public.jadwal.index', $base)"
                    :prev-url="route('public.jadwal.index', array_merge($base, ['month' => $month->subMonth()->format('Y-m'), 'view' => 'kalender']))"
                    :next-url="route('public.jadwal.index', array_merge($base, ['month' => $month->addMonth()->format('Y-m'), 'view' => 'kalender']))" />
            @elseif ($schedules->isEmpty())
                <x-empty-state title="Belum ada kegiatan" :reset-url="route('public.jadwal.index')">
                    Tidak ada jadwal terbit yang cocok pada {{ $month->translatedFormat('F Y') }}. Coba bulan lain atau hapus beberapa filter.
                </x-empty-state>
            @else
                <x-schedule-list :schedules="$schedules" :today-divider="$month->isSameMonth(today())" />
            @endif
        </div>
    </section>
@endsection
