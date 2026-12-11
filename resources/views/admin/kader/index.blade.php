@extends('layouts.panel')
@section('title', 'Data Kader')
@php $crumbs = ['Data Kader' => null]; @endphp

@section('content')
    <x-panel.title title="Data Kader" lead="Kelola akun kader dan penugasannya. Satu akun kader hanya ditugaskan pada satu Posyandu.">
        <a href="{{ route('admin.kader.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" /> Tambah Kader</a>
    </x-panel.title>

    <section class="pc-card" aria-label="Daftar kader">
        <form method="GET" action="{{ route('admin.kader.index') }}" class="pc-filter-row row g-3 align-items-end" role="search">
            <div class="col-lg-6">
                <label class="form-label" for="search">Cari nama kader</label>
                <div class="pc-input-icon">
                    <x-icon name="search" size="18" />
                    <input type="search" class="form-control" id="search" name="search" value="{{ $filters['search'] }}" placeholder="Nama kader">
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="posyandu_id">Posyandu</label>
                <select class="form-select" id="posyandu_id" name="posyandu_id" data-autosubmit>
                    <option value="">Semua Posyandu</option>
                    @foreach ($posyanduOptions as $p)
                        <option value="{{ $p->id }}" @selected($filters['posyandu_id'] === (string) $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="status">Status akun</label>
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
                        <th scope="col">Nama kader</th>
                        <th scope="col">Email</th>
                        <th scope="col">Posyandu penugasan</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kaders as $k)
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-3">
                                    <x-avatar :user="$k" />
                                    <span>
                                        <a href="{{ route('admin.kader.show', $k) }}" class="cell-title text-reset">{{ $k->name }}</a>
                                        <span class="cell-sub">Sejak {{ $k->created_at?->translatedFormat('j M Y') }}</span>
                                    </span>
                                </span>
                            </td>
                            <td>{{ $k->email }}</td>
                            <td>{{ $k->posyandu?->name ?? '—' }}</td>
                            <td><span @class(['pc-dot', 'is-on' => $k->is_active, 'is-off' => ! $k->is_active])>{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="cell-actions">
                                <x-panel.row-actions :label="$k->name"
                                    :show="route('admin.kader.show', $k)"
                                    :edit="route('admin.kader.edit', $k)"
                                    :destroy="auth()->user()->can('delete', $k) ? route('admin.kader.destroy', $k) : null"
                                    :confirm="'Hapus akun kader '.$k->name.'? Akun yang dihapus tidak dapat login lagi.'" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-body-secondary py-4">Tidak ada kader yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$kaders" summary class="pc-table-foot" />
    </section>
@endsection
