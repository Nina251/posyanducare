@extends('layouts.panel')
@section('title', 'Jadwal Posyandu')
@php
    $crumbs = ['Jadwal Posyandu' => null];
    $isAdmin = $routePrefix === 'admin';
    $posyanduName = auth()->user()->posyandu?->name;
    // Pilihan bulan: 6 bulan ke belakang s.d. 6 bulan ke depan (format Y-m, divalidasi di repository).
    $months = collect(range(-6, 6))->mapWithKeys(fn ($i) => [today()->startOfMonth()->addMonths($i)->format('Y-m') => today()->startOfMonth()->addMonths($i)->translatedFormat('F Y')]);
    if ($filters['month'] && ! $months->has($filters['month']) && preg_match('/^\d{4}-\d{2}$/', $filters['month'])) {
        $months->put($filters['month'], \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $filters['month'].'-01')->translatedFormat('F Y'));
    }
@endphp

@section('content')
    <x-panel.title title="Jadwal Posyandu" :lead="$isAdmin ? 'Kelola jadwal seluruh Posyandu.' : 'Jadwal kegiatan '.$posyanduName.'. Anda dapat menambah dan mengubah jadwal.'">
        <a href="{{ route($routePrefix.'.jadwal.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" /> Tambah Jadwal</a>
    </x-panel.title>

    @unless ($isAdmin)
        <div class="pc-callout is-lock mb-4">
            <x-icon name="lock" size="18" />
            <div>Jadwal yang sudah dibuat tidak dapat dihapus oleh kader. Untuk membatalkan kegiatan, ubah statusnya menjadi <strong>Dibatalkan</strong>, atau hubungi Admin.</div>
        </div>
    @endunless

    <section class="pc-card" aria-label="Daftar jadwal">
        <form method="GET" action="{{ route($routePrefix.'.jadwal.index') }}" class="pc-filter-row row g-3 align-items-end" role="search">
            <div @class(['col-lg-4' => $isAdmin, 'col-lg-5' => ! $isAdmin])>
                <label class="form-label" for="search">Cari kegiatan</label>
                <div class="pc-input-icon">
                    <x-icon name="search" size="18" />
                    <input type="search" class="form-control" id="search" name="search" value="{{ $filters['search'] }}" placeholder="{{ $isAdmin ? 'Kegiatan atau Posyandu' : 'Nama kegiatan' }}">
                </div>
            </div>
            @if ($isAdmin)
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="posyandu_id">Posyandu</label>
                    <select class="form-select" id="posyandu_id" name="posyandu_id" data-autosubmit>
                        <option value="">Semua Posyandu</option>
                        @foreach ($posyanduOptions as $p)
                            <option value="{{ $p->id }}" @selected(($filters['posyandu_id'] ?? null) === (string) $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div @class(['col-sm-6', 'col-lg-2' => $isAdmin, 'col-lg-3' => ! $isAdmin])>
                <label class="form-label" for="month">Tanggal</label>
                <select class="form-select" id="month" name="month" data-autosubmit>
                    <option value="">Semua bulan</option>
                    @foreach ($months as $value => $label)
                        <option value="{{ $value }}" @selected($filters['month'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div @class(['col-sm-6', 'col-lg-2']) >
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status" data-autosubmit>
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\ScheduleStatus::cases() as $st)
                        <option value="{{ $st->value }}" @selected($filters['status'] === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div @class(['col-sm-6', 'col-lg-2'])>
                <label class="form-label" for="publication">Publikasi</label>
                <select class="form-select" id="publication" name="publication" data-autosubmit>
                    <option value="">Semua</option>
                    @foreach (\App\Enums\PublicationStatus::cases() as $st)
                        <option value="{{ $st->value }}" @selected($filters['publication'] === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="visually-hidden">Terapkan filter</button>
        </form>

        <div class="pc-table-wrap">
            <table class="pc-table">
                <thead>
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Kegiatan</th>
                        <th scope="col">Jam</th>
                        <th scope="col">Lokasi</th>
                        <th scope="col">Status</th>
                        <th scope="col">Publikasi</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $s)
                        @php $published = $s->publication_status === \App\Enums\PublicationStatus::Published; @endphp
                        <tr>
                            <td><x-panel.date-cell :date="$s->date" /></td>
                            <td>
                                <a href="{{ route($routePrefix.'.jadwal.show', $s) }}" class="cell-title text-reset">{{ $s->title }}</a>
                                @if ($isAdmin)<span class="cell-sub">{{ $s->posyandu->name }}</span>@endif
                            </td>
                            <td class="text-nowrap">{{ $s->timeRange() }} WIB</td>
                            <td>{{ $s->location }}</td>
                            <td><x-stamp :status="$s->status" /></td>
                            <td><span @class(['pc-dot', 'is-on' => $published, 'is-off' => ! $published])>{{ $s->publication_status->label() }}</span></td>
                            <td class="cell-actions">
                                <x-panel.row-actions :label="$s->title"
                                    :show="route($routePrefix.'.jadwal.show', $s)"
                                    :edit="route($routePrefix.'.jadwal.edit', $s)"
                                    :destroy="$isAdmin && auth()->user()->can('delete', $s) ? route('admin.jadwal.destroy', $s) : null"
                                    :confirm="'Hapus jadwal '.$s->title.'? Untuk membatalkan kegiatan, lebih baik ubah statusnya menjadi Dibatalkan.'" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-body-secondary py-4">Belum ada jadwal yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$schedules" summary class="pc-table-foot" />
    </section>
@endsection
