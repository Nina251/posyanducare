@extends('layouts.panel')
@section('title', 'Artikel Edukasi')
@php $crumbs = ['Artikel Edukasi' => null]; @endphp

@section('content')
    <x-panel.title title="Artikel Edukasi" lead="Tulis, terbitkan, dan perbarui artikel edukasi untuk orang tua.">
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" /> Tambah Artikel</a>
    </x-panel.title>

    <section class="pc-card" aria-label="Daftar artikel">
        <form method="GET" action="{{ route('admin.artikel.index') }}" class="pc-filter-row row g-3 align-items-end" role="search">
            <div class="col-lg-6">
                <label class="form-label" for="search">Cari artikel</label>
                <div class="pc-input-icon">
                    <x-icon name="search" size="18" />
                    <input type="search" class="form-control" id="search" name="search" value="{{ $filters['search'] }}" placeholder="Judul artikel">
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="category">Kategori</label>
                <select class="form-select" id="category" name="category" data-autosubmit>
                    <option value="">Semua kategori</option>
                    @foreach (\App\Enums\ArticleCategory::cases() as $c)
                        <option value="{{ $c->value }}" @selected($filters['category'] === $c->value)>{{ $c->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status" data-autosubmit>
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\ArticleStatus::cases() as $c)
                        <option value="{{ $c->value }}" @selected($filters['status'] === $c->value)>{{ $c->label() }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="visually-hidden">Terapkan filter</button>
        </form>

        <div class="pc-table-wrap">
            <table class="pc-table">
                <thead>
                    <tr>
                        <th scope="col">Artikel</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tanggal publikasi</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $a)
                        <tr>
                            <td style="min-width: 22rem">
                                <span class="d-flex gap-3 align-items-center">
                                    <x-thumb :article="$a" class="pc-thumb-mini" />
                                    <span>
                                        <a href="{{ route('admin.artikel.show', $a) }}" class="cell-title text-reset">{{ $a->title }}</a>
                                        <span class="cell-sub">Diperbarui {{ $a->updated_at?->translatedFormat('j M Y') }}</span>
                                    </span>
                                </span>
                            </td>
                            <td><span class="pc-chip is-mint">{{ $a->category->label() }}</span></td>
                            <td class="text-nowrap">{{ $a->published_at?->translatedFormat('j M Y') ?? '—' }}</td>
                            <td><x-stamp :status="$a->status" /></td>
                            <td class="cell-actions">
                                <x-panel.row-actions :label="$a->title"
                                    :show="route('admin.artikel.show', $a)"
                                    :edit="route('admin.artikel.edit', $a)"
                                    :destroy="auth()->user()->can('delete', $a) ? route('admin.artikel.destroy', $a) : null"
                                    :confirm="'Hapus artikel '.$a->title.'? Tindakan ini tidak dapat dibatalkan.'" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-body-secondary py-4">Belum ada artikel yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$articles" summary class="pc-table-foot" />
    </section>
@endsection
