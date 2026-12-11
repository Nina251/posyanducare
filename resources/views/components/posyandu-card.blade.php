@props(['posyandu'])
@php($next = $posyandu->nextPublicSchedule)
<article class="pc-posyandu-card">
    <h3 class="pc-posyandu-card__name">{{ $posyandu->name }}</h3>
    <div class="pc-posyandu-card__addr">
        <x-icon name="map-pin" size="16" class="mt-1" />
        <span>{{ $posyandu->address }}</span>
        <span></span>
        <span>Kec. {{ $posyandu->district }}, {{ $posyandu->city }}</span>
    </div>
    <div class="pc-posyandu-card__next">
        <x-date-tile :date="$next?->date" />
        <div>
            <small>Jadwal berikutnya</small>
            @if ($next)
                <strong>{{ $next->date->translatedFormat('l, j F Y') }}</strong>
                <small>{{ $next->timeRange() }} WIB</small>
            @else
                <strong>Belum ada jadwal terbit</strong>
            @endif
        </div>
    </div>
    <div class="pc-posyandu-card__foot">
        <span class="pc-chip">{{ $posyandu->district }}</span>
        <a href="{{ route('public.posyandu.show', $posyandu->slug) }}" class="pc-link-arrow stretched-link-off">
            Lihat Detail <x-icon name="arrow-right" size="16" /><span class="visually-hidden"> {{ $posyandu->name }}</span>
        </a>
    </div>
</article>
