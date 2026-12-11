@props(['title', 'action', 'method' => 'POST', 'close', 'submit' => 'Simpan', 'files' => false, 'wide' => false, 'lead' => 'Kolom bertanda * wajib diisi.'])
{{-- Laci form kanan (frame "Form Tambah …"). Dipakai statis di halaman create/edit; Batal/tutup kembali ke $close. --}}
<div class="pc-drawer-page" data-drawer data-drawer-close="{{ $close }}">
    <a href="{{ $close }}" class="pc-drawer-backdrop" tabindex="-1" aria-hidden="true"></a>
    <form method="POST" action="{{ $action }}" @class(['pc-drawer', 'is-wide' => $wide]) role="dialog" aria-modal="true" aria-labelledby="drawer-title" @if ($files) enctype="multipart/form-data" @endif novalidate>
        @csrf
        @if (strtoupper($method) !== 'POST') @method($method) @endif
        <div class="pc-drawer__head">
            <div>
                <h1 id="drawer-title">{{ $title }}</h1>
                <p>{{ $lead }}</p>
            </div>
            <a href="{{ $close }}" class="pc-drawer__close" aria-label="Tutup"><x-icon name="x" size="20" /></a>
        </div>
        <div class="pc-drawer__body">
            @if ($errors->any())
                <div class="pc-callout is-danger mb-3" role="alert">
                    <x-icon name="circle-alert" size="20" />
                    <div>Periksa kembali isian yang ditandai.</div>
                </div>
            @endif
            {{ $slot }}
        </div>
        <div class="pc-drawer__foot">
            <a href="{{ $close }}" class="btn btn-outline-ink">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check" size="18" /> {{ $submit }}</button>
        </div>
    </form>
</div>
