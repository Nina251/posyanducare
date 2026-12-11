@props(['group', 'detailed' => false])
{{-- $group: ['name','category' => ServiceCategory,'description','preparation','posyandus' => Collection] --}}
@php($posyandus = $group['posyandus'])
<article class="pc-service">
    <span class="pc-service__icon"><x-icon :name="\App\Support\ServiceIcon::for($group['name'], $group['category'])" size="20" /></span>
    @if ($detailed)
        <div class="mb-2"><span class="pc-chip d-flex">{{ $group['category']->label() }}</span></div>
    @endif
    <h3 class="pc-service__title">{{ $group['name'] }}</h3>
    <p class="pc-service__desc">{{ $group['description'] }}</p>
    @if ($detailed && $group['preparation'])
        <p class="pc-service__desc"><strong>Persiapan:</strong> {{ $group['preparation'] }}</p>
    @endif
    <div class="pc-service__avail">
        @if ($detailed && $posyandus->isNotEmpty())
            <span>Tersedia di {{ $posyandus->count() }} Posyandu:</span>
            @foreach ($posyandus->take(3) as $p)
                <a href="{{ route('public.posyandu.show', $p->slug) }}" class="text-reset">{{ \Illuminate\Support\Str::replaceStart('Posyandu ', '', $p->name) }}</a>{{ $loop->last ? '' : ',' }}
            @endforeach
            @if ($posyandus->count() > 3)
                <span>+{{ $posyandus->count() - 3 }} lainnya</span>
            @endif
        @else
            Tersedia di {{ $posyandus->count() }} Posyandu
        @endif
    </div>
</article>
