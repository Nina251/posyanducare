@extends('layouts.panel')
@section('title', $service->name)
@php
    $isAdmin = $routePrefix === 'admin';
    $crumbs = ['Informasi Layanan' => route($routePrefix.'.layanan.index'), $service->name => null];
@endphp

@section('content')
    <div class="pc-page-title">
        <div class="d-flex gap-3 align-items-center">
            <span class="pc-icon-tile is-lg"><x-icon :name="\App\Support\ServiceIcon::for($service->name, $service->category)" size="24" /></span>
            <div>
                <a href="{{ route($routePrefix.'.layanan.index') }}" class="pc-link-arrow mb-1 d-inline-flex"><x-icon name="arrow-left" size="16" /> Informasi Layanan</a>
                <h1 class="pc-h1 mb-0">{{ $service->name }}</h1>
                <p class="mb-0">{{ $service->posyandu->name }}</p>
            </div>
        </div>
        <a href="{{ route($routePrefix.'.layanan.edit', $service) }}" class="btn btn-primary"><x-icon name="pencil" size="18" /> Ubah</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="pc-card" aria-labelledby="detail-layanan">
                <div class="pc-card__head"><h2 id="detail-layanan">Detail layanan</h2></div>
                <div class="pc-card__body pt-1">
                    <x-panel.kv :rows="[
                        'Kategori' => $service->category->label(),
                        'Deskripsi' => $service->description,
                        'Persiapan' => $service->preparation,
                        'Posyandu' => $service->posyandu->name,
                        'Dibuat oleh' => $service->creator?->name,
                        'Terakhir diubah' => trim(($service->editor?->name ?? '').' · '.$service->updated_at?->translatedFormat('j M Y, H.i'), ' ·'),
                    ]">
                        <div>
                            <dt>Status</dt>
                            <dd><span @class(['pc-dot', 'is-on' => $service->is_active, 'is-off' => ! $service->is_active])>{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span></dd>
                        </div>
                    </x-panel.kv>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            @if ($isAdmin)
                @can('delete', $service)
                    <section class="pc-card" aria-labelledby="zona-hapus">
                        <div class="pc-card__head"><h2 id="zona-hapus">Hapus layanan</h2></div>
                        <div class="pc-card__body">
                            <p class="small text-body-secondary">Untuk menghentikan sementara, ubah status menjadi Nonaktif.</p>
                            <form method="POST" action="{{ route('admin.layanan.destroy', $service) }}" data-confirm="Hapus layanan {{ $service->name }}? Tindakan ini tidak dapat dibatalkan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger"><x-icon name="trash-2" size="18" /> Hapus layanan</button>
                            </form>
                        </div>
                    </section>
                @endcan
            @else
                <div class="pc-callout is-lock">
                    <x-icon name="lock" size="18" />
                    <div>Layanan tidak dapat dihapus oleh kader. Nonaktifkan layanan yang sedang tidak tersedia.</div>
                </div>
            @endif
        </div>
    </div>
@endsection
