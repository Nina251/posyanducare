@props(['title', 'lead' => null])
{{-- Judul halaman panel + deskripsi; slot untuk tombol aksi di kanan. --}}
<div class="pc-page-title">
    <div>
        <h1 class="pc-h1 mb-0">{{ $title }}</h1>
        @if ($lead)<p>{{ $lead }}</p>@endif
    </div>
    @if (trim($slot))
        <div class="d-flex gap-2 flex-wrap">{{ $slot }}</div>
    @endif
</div>
