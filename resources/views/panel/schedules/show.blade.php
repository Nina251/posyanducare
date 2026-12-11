@extends('layouts.panel')
@section('title', $schedule->title)
@php
    $isAdmin = $routePrefix === 'admin';
    $crumbs = ['Jadwal Posyandu' => route($routePrefix.'.jadwal.index'), $schedule->title => null];
@endphp

@section('content')
    <div class="pc-page-title">
        <div>
            <a href="{{ route($routePrefix.'.jadwal.index') }}" class="pc-link-arrow mb-2 d-inline-flex"><x-icon name="arrow-left" size="16" /> Jadwal Posyandu</a>
            <h1 class="pc-h1 mb-0">{{ $schedule->title }}</h1>
            <p>{{ $schedule->posyandu->name }}</p>
        </div>
        <a href="{{ route($routePrefix.'.jadwal.edit', $schedule) }}" class="btn btn-primary"><x-icon name="pencil" size="18" /> Ubah</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="pc-card" aria-labelledby="detail-jadwal">
                <div class="pc-card__head">
                    <h2 id="detail-jadwal">Detail kegiatan</h2>
                    <x-stamp :status="$schedule->status" />
                </div>
                <div class="pc-card__body pt-1">
                    <x-panel.kv :rows="[
                        'Tanggal' => $schedule->date->translatedFormat('l, j F Y'),
                        'Jam' => $schedule->timeRange().' WIB',
                        'Lokasi' => $schedule->location,
                        'Posyandu' => $schedule->posyandu->name,
                        'Deskripsi' => $schedule->description,
                        'Publikasi' => $schedule->publication_status->label(),
                        'Dibuat oleh' => $schedule->creator?->name,
                        'Terakhir diubah' => trim(($schedule->editor?->name ?? '').' · '.$schedule->updated_at?->translatedFormat('j M Y, H.i'), ' ·'),
                    ]" />
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <div class="mb-4"><x-date-tile :date="$schedule->date" /></div>
            @if ($isAdmin)
                @can('delete', $schedule)
                    <section class="pc-card" aria-labelledby="zona-hapus">
                        <div class="pc-card__head"><h2 id="zona-hapus">Hapus jadwal</h2></div>
                        <div class="pc-card__body">
                            <p class="small text-body-secondary">Untuk kegiatan yang batal, lebih baik ubah status menjadi Dibatalkan agar warga tetap mendapat informasi.</p>
                            <form method="POST" action="{{ route('admin.jadwal.destroy', $schedule) }}" data-confirm="Hapus jadwal {{ $schedule->title }}? Tindakan ini tidak dapat dibatalkan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger"><x-icon name="trash-2" size="18" /> Hapus jadwal</button>
                            </form>
                        </div>
                    </section>
                @endcan
            @else
                <div class="pc-callout is-lock">
                    <x-icon name="lock" size="18" />
                    <div>Jadwal tidak dapat dihapus oleh kader. Untuk membatalkan kegiatan, ubah statusnya menjadi <strong>Dibatalkan</strong>, atau hubungi Admin.</div>
                </div>
            @endif
        </div>
    </div>
@endsection
