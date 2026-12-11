@props(['article'])
{{-- Thumbnail artikel: unggahan bila ada, selain itu ilustrasi preset (SVG lokal). --}}
@php
    $src = $article->thumbnail_path
        ? \App\Support\ImageStorage::url($article->thumbnail_path)
        : asset('images/thumbnails/'.($article->thumbnail_preset?->value ?? 'grafik-kms').'.svg');
@endphp
<span {{ $attributes->class(['pc-thumb']) }}>
    <img src="{{ $src }}" alt="" loading="lazy" decoding="async">
</span>
