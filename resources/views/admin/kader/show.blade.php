@extends('layouts.panel')
@section('title', $kader->name)
@php $crumbs = ['Data Kader' => route('admin.kader.index'), $kader->name => null]; @endphp

@section('content')
    <div class="pc-page-title">
        <div class="d-flex align-items-center gap-3">
            <x-avatar :user="$kader" large />
            <div>
                <a href="{{ route('admin.kader.index') }}" class="pc-link-arrow mb-1 d-inline-flex"><x-icon name="arrow-left" size="16" /> Data Kader</a>
                <h1 class="pc-h1 mb-0">{{ $kader->name }}</h1>
                <p class="mb-0">{{ $kader->posyandu?->name ?? 'Belum ditugaskan' }}</p>
            </div>
        </div>
        <a href="{{ route('admin.kader.edit', $kader) }}" class="btn btn-primary"><x-icon name="pencil" size="18" /> Ubah</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <section class="pc-card" aria-labelledby="info-kader">
                <div class="pc-card__head"><h2 id="info-kader">Informasi akun</h2></div>
                <div class="pc-card__body pt-1">
                    <x-panel.kv :rows="[
                        'Email' => $kader->email,
                        'Peran' => 'Kader',
                        'Posyandu penugasan' => $kader->posyandu?->name,
                        'Hak akses' => 'Melihat, menambah, dan mengubah jadwal serta layanan Posyandu penugasan. Tidak dapat menghapus data.',
                        'Aktif sejak' => $kader->created_at?->translatedFormat('j F Y'),
                        'Login terakhir' => $kader->last_login_at?->translatedFormat('j F Y, H.i').($kader->last_login_at ? ' WIB' : 'Belum pernah'),
                    ]">
                        <div>
                            <dt>Status</dt>
                            <dd><span @class(['pc-dot', 'is-on' => $kader->is_active, 'is-off' => ! $kader->is_active])>{{ $kader->is_active ? 'Aktif' : 'Nonaktif' }}</span></dd>
                        </div>
                    </x-panel.kv>
                </div>
            </section>
        </div>
        <div class="col-xl-5">
            @can('delete', $kader)
                <section class="pc-card" aria-labelledby="zona-hapus">
                    <div class="pc-card__head"><h2 id="zona-hapus">Hapus akun</h2></div>
                    <div class="pc-card__body">
                        <p class="small text-body-secondary">Untuk menghentikan akses sementara, ubah status menjadi nonaktif. Riwayat aktivitas kader tetap tersimpan.</p>
                        <form method="POST" action="{{ route('admin.kader.destroy', $kader) }}" data-confirm="Hapus akun kader {{ $kader->name }}? Tindakan ini tidak dapat dibatalkan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"><x-icon name="trash-2" size="18" /> Hapus akun</button>
                        </form>
                    </div>
                </section>
            @endcan
        </div>
    </div>
@endsection
