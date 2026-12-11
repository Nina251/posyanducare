@extends('layouts.panel')
@section('title', 'Informasi Layanan')
@php
    $crumbs = ['Informasi Layanan' => null];
    $isAdmin = $routePrefix === 'admin';
    $posyanduName = auth()->user()->posyandu?->name;
@endphp

@section('content')
    <x-panel.title title="Informasi Layanan" :lead="$isAdmin ? 'Kelola layanan di setiap Posyandu. Setiap layanan terikat ke satu Posyandu.' : 'Layanan yang tersedia di '.$posyanduName.'.'">
        <a href="{{ route($routePrefix.'.layanan.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" /> Tambah Layanan</a>
    </x-panel.title>

    @unless ($isAdmin)
        <div class="pc-callout is-lock mb-4">
            <x-icon name="lock" size="18" />
            <div>Kader dapat menambah dan mengubah layanan, tetapi tidak dapat menghapus. Nonaktifkan layanan yang sedang tidak tersedia.</div>
        </div>
    @endunless

    <section class="pc-card" aria-label="Daftar layanan">
        <form method="GET" action="{{ route($routePrefix.'.layanan.index') }}" class="pc-filter-row row g-3 align-items-end" role="search">
            <div @class(['col-lg-6' => $isAdmin, 'col-lg-8' => ! $isAdmin])>
                <label class="form-label" for="search">Cari layanan</label>
                <div class="pc-input-icon">
                    <x-icon name="search" size="18" />
                    <input type="search" class="form-control" id="search" name="search" value="{{ $filters['search'] }}" placeholder="Nama layanan">
                </div>
            </div>
            @if ($isAdmin)
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="posyandu_id">Posyandu</label>
                    <select class="form-select" id="posyandu_id" name="posyandu_id" data-autosubmit>
                        <option value="">Semua Posyandu</option>
                        @foreach ($posyanduOptions as $p)
                            <option value="{{ $p->id }}" @selected(($filters['posyandu_id'] ?? null) === (string) $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div @class(['col-sm-6', 'col-lg-3' => $isAdmin, 'col-lg-4' => ! $isAdmin])>
                <label class="form-label" for="category">Kategori</label>
                <select class="form-select" id="category" name="category" data-autosubmit>
                    <option value="">Semua kategori</option>
                    @foreach (\App\Enums\ServiceCategory::cases() as $c)
                        <option value="{{ $c->value }}" @selected($filters['category'] === $c->value)>{{ $c->label() }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="visually-hidden">Terapkan filter</button>
        </form>

        <div class="pc-table-wrap">
            <table class="pc-table">
                <thead>
                    <tr>
                        <th scope="col">Layanan</th>
                        @if ($isAdmin)<th scope="col">Posyandu</th>@endif
                        <th scope="col">Kategori</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $s)
                        <tr>
                            <td style="min-width: 18rem">
                                <span class="d-flex gap-3 align-items-start">
                                    <span class="pc-icon-tile"><x-icon :name="\App\Support\ServiceIcon::for($s->name, $s->category)" size="18" /></span>
                                    <span>
                                        <a href="{{ route($routePrefix.'.layanan.show', $s) }}" class="cell-title text-reset">{{ $s->name }}</a>
                                        <span class="cell-sub">{{ \Illuminate\Support\Str::limit($s->description, 60) }}</span>
                                    </span>
                                </span>
                            </td>
                            @if ($isAdmin)<td>{{ $s->posyandu->name }}</td>@endif
                            <td><span class="pc-chip">{{ $s->category->label() }}</span></td>
                            <td><span @class(['pc-dot', 'is-on' => $s->is_active, 'is-off' => ! $s->is_active])>{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="cell-actions">
                                <x-panel.row-actions :label="$s->name"
                                    :show="route($routePrefix.'.layanan.show', $s)"
                                    :edit="route($routePrefix.'.layanan.edit', $s)"
                                    :destroy="$isAdmin && auth()->user()->can('delete', $s) ? route('admin.layanan.destroy', $s) : null"
                                    :confirm="'Hapus layanan '.$s->name.'? Untuk menghentikan sementara, ubah status menjadi Nonaktif.'" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isAdmin ? 5 : 4 }}" class="text-body-secondary py-4">Belum ada layanan yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$services" summary class="pc-table-foot" />
    </section>
@endsection
