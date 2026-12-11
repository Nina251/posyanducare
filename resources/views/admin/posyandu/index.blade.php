@extends('layouts.panel')
@section('title', 'Data Posyandu')
@php $crumbs = ['Data Posyandu' => null]; @endphp

@section('content')
    <x-panel.title title="Data Posyandu" lead="Kelola seluruh Posyandu yang tampil di situs publik.">
        <a href="{{ route('admin.posyandu.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" /> Tambah Posyandu</a>
    </x-panel.title>

    <section class="pc-card" aria-label="Daftar Posyandu">
        <form method="GET" action="{{ route('admin.posyandu.index') }}" class="pc-filter-row row g-3 align-items-end" role="search">
            <div class="col-lg-6">
                <label class="form-label" for="search">Cari nama Posyandu</label>
                <div class="pc-input-icon">
                    <x-icon name="search" size="18" />
                    <input type="search" class="form-control" id="search" name="search" value="{{ $filters['search'] }}" placeholder="Nama Posyandu">
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="city">Wilayah</label>
                <select class="form-select" id="city" name="city" data-autosubmit>
                    <option value="">Semua wilayah</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" @selected($filters['city'] === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status" data-autosubmit>
                    <option value="">Semua status</option>
                    <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="visually-hidden">Terapkan filter</button>
        </form>

        <div class="pc-table-wrap">
            <table class="pc-table">
                <thead>
                    <tr>
                        <th scope="col">Nama Posyandu</th>
                        <th scope="col">Kecamatan</th>
                        <th scope="col">Kelurahan</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Jumlah kader</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posyandus as $p)
                        <tr>
                            <td>
                                <a href="{{ route('admin.posyandu.show', $p) }}" class="cell-title text-reset">{{ $p->name }}</a>
                                <span class="cell-sub">{{ $p->city }}</span>
                            </td>
                            <td>{{ $p->district }}</td>
                            <td>{{ $p->village }}</td>
                            <td style="min-width: 12rem">{{ $p->address }}</td>
                            <td>{{ $p->kaders_count }}</td>
                            <td><span @class(['pc-dot', 'is-on' => $p->is_active, 'is-off' => ! $p->is_active])>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="cell-actions">
                                <x-panel.row-actions :label="$p->name"
                                    :show="route('admin.posyandu.show', $p)"
                                    :edit="route('admin.posyandu.edit', $p)"
                                    :destroy="auth()->user()->can('delete', $p) ? route('admin.posyandu.destroy', $p) : null"
                                    :confirm="'Hapus '.$p->name.'? Posyandu yang masih memiliki kader, jadwal, atau layanan tidak dapat dihapus — nonaktifkan saja.'" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-body-secondary py-4">Tidak ada Posyandu yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$posyandus" summary class="pc-table-foot" />
    </section>
@endsection
