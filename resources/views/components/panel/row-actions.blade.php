@props(['show' => null, 'edit' => null, 'destroy' => null, 'label' => 'data', 'confirm' => null])
{{-- Aksi baris tabel: lihat, ubah, hapus. Tombol hapus hanya dirender bila $destroy diisi (pemanggil memeriksa @can). --}}
<div class="d-inline-flex align-items-center gap-1">
    @if ($show)
        <a href="{{ $show }}" class="btn btn-icon" title="Lihat" aria-label="Lihat {{ $label }}"><x-icon name="eye" size="18" /></a>
    @endif
    @if ($edit)
        <a href="{{ $edit }}" class="btn btn-icon" title="Ubah" aria-label="Ubah {{ $label }}"><x-icon name="pencil" size="18" /></a>
    @endif
    @if ($destroy)
        <form method="POST" action="{{ $destroy }}" data-confirm="{{ $confirm ?? 'Hapus '.$label.'? Tindakan ini tidak dapat dibatalkan.' }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-icon is-danger" title="Hapus" aria-label="Hapus {{ $label }}"><x-icon name="trash-2" size="18" /></button>
        </form>
    @endif
</div>
