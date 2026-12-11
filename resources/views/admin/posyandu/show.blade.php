@extends('layouts.panel')
@section('title', $posyandu->name)
@php
    $crumbs = ['Data Posyandu' => route('admin.posyandu.index'), $posyandu->name => null];
    $photo = $posyandu->photo_path ? \App\Support\ImageStorage::url($posyandu->photo_path) : null;
@endphp

@section('content')
    <div class="pc-page-title">
        <div>
            <a href="{{ route('admin.posyandu.index') }}" class="pc-link-arrow mb-2 d-inline-flex"><x-icon name="arrow-left" size="16" /> Data Posyandu</a>
            <h1 class="pc-h1 mb-0 d-flex align-items-center gap-3 flex-wrap">{{ $posyandu->name }} <x-stamp :status="$posyandu->is_active ? 'active' : 'inactive'" /></h1>
            <p>{{ $posyandu->regionLabel() }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if ($posyandu->is_active)
                <a href="{{ route('public.posyandu.show', $posyandu->slug) }}" class="btn btn-outline-ink"><x-icon name="external-link" size="18" /> Lihat di situs</a>
            @endif
            <a href="{{ route('admin.posyandu.edit', $posyandu) }}" class="btn btn-primary"><x-icon name="pencil" size="18" /> Ubah</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="pc-card mb-4" aria-labelledby="info-posyandu">
                <div class="pc-card__head"><h2 id="info-posyandu">Informasi Posyandu</h2></div>
                <div class="pc-card__body pt-1">
                    <x-panel.kv :rows="[
                        'Deskripsi' => $posyandu->description,
                        'Alamat' => $posyandu->address,
                        'Wilayah' => $posyandu->regionLabel(),
                        'Lokasi kegiatan' => $posyandu->activity_location,
                        'Kontak' => $posyandu->contact_email,
                        'Informasi tambahan' => $posyandu->additional_info,
                        'Koordinat peta' => $posyandu->latitude !== null ? $posyandu->latitude.', '.$posyandu->longitude : 'Belum dicatat',
                    ]" />
                </div>
            </section>

            <section class="pc-card" aria-labelledby="kader-posyandu">
                <div class="pc-card__head">
                    <h2 id="kader-posyandu">Kader bertugas</h2>
                    <a href="{{ route('admin.kader.create') }}" class="pc-link-arrow">Tambah kader <x-icon name="arrow-right" size="16" /></a>
                </div>
                <div class="pc-table-wrap">
                    <table class="pc-table">
                        <thead><tr><th scope="col">Nama</th><th scope="col">Email</th><th scope="col">Status</th></tr></thead>
                        <tbody>
                            @forelse ($posyandu->kaders as $k)
                                <tr>
                                    <td><a href="{{ route('admin.kader.show', $k) }}" class="cell-title text-reset">{{ $k->name }}</a></td>
                                    <td>{{ $k->email }}</td>
                                    <td><span @class(['pc-dot', 'is-on' => $k->is_active, 'is-off' => ! $k->is_active])>{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-body-secondary">Belum ada kader.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="pc-card mb-4" aria-label="Foto kegiatan">
                <div class="pc-card__body">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="Foto kegiatan {{ $posyandu->name }}" class="img-fluid rounded border border-dark">
                    @else
                        <div class="pc-upload" style="cursor: default"><x-icon name="image" size="22" /> Belum ada foto. Situs publik memakai foto ilustrasi.</div>
                    @endif
                </div>
            </section>

            <section class="pc-card mb-4" aria-labelledby="ringkasan">
                <div class="pc-card__head"><h2 id="ringkasan">Ringkasan</h2></div>
                <div class="pc-card__body pt-1">
                    <x-panel.kv :rows="[
                        'Jadwal' => $posyandu->schedules_count.' jadwal',
                        'Layanan' => $posyandu->services_count.' layanan',
                        'Kader' => $posyandu->kaders->count().' akun',
                        'Ditambahkan' => $posyandu->created_at?->translatedFormat('j F Y'),
                    ]" />
                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        <a href="{{ route('admin.jadwal.index', ['posyandu_id' => $posyandu->id]) }}" class="btn btn-sm btn-outline-ink">Lihat jadwal</a>
                        <a href="{{ route('admin.layanan.index', ['posyandu_id' => $posyandu->id]) }}" class="btn btn-sm btn-outline-ink">Lihat layanan</a>
                    </div>
                </div>
            </section>

            @can('delete', $posyandu)
                <section class="pc-card" aria-labelledby="zona-hapus">
                    <div class="pc-card__head"><h2 id="zona-hapus">Hapus Posyandu</h2></div>
                    <div class="pc-card__body">
                        <p class="small text-body-secondary">Posyandu yang masih memiliki kader, jadwal, atau layanan tidak dapat dihapus. Nonaktifkan saja agar tidak tampil di situs publik.</p>
                        <form method="POST" action="{{ route('admin.posyandu.destroy', $posyandu) }}" data-confirm="Hapus {{ $posyandu->name }}? Tindakan ini tidak dapat dibatalkan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"><x-icon name="trash-2" size="18" /> Hapus Posyandu</button>
                        </form>
                    </div>
                </section>
            @endcan
        </div>
    </div>
@endsection
