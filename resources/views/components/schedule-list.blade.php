@props(['schedules', 'showPosyandu' => true, 'todayDivider' => true])
{{-- Daftar jadwal kronologis dengan pemisah "HARI INI" sebelum jadwal pertama ≥ hari ini. --}}
@php($dividerShown = false)
@php($anchored = [])
<div {{ $attributes->class(['pc-schedule-list']) }}>
    @foreach ($schedules as $schedule)
        @if ($todayDivider && ! $dividerShown && $schedule->date->gte(today()))
            @php($dividerShown = true)
            <div class="pc-today-divider" role="separator">Hari ini · {{ now()->translatedFormat('l, j F Y') }}</div>
        @endif
        @php($key = $schedule->date->format('Y-m-d'))
        <article @if (! isset($anchored[$key])) id="tgl-{{ $key }}" @php($anchored[$key] = true) @endif @class([
            'pc-schedule-row',
            'is-sunday' => $schedule->date->isSunday(),
            'is-cancelled' => $schedule->status === \App\Enums\ScheduleStatus::Cancelled,
        ])>
            <div class="pc-schedule-row__date">
                <span class="pc-schedule-row__day">{{ $schedule->date->day }}</span>
                <span class="pc-schedule-row__dow">{{ $schedule->date->translatedFormat('l') }}<br>{{ $schedule->date->translatedFormat('M') }}<br>{{ $schedule->date->year }}</span>
            </div>
            <div>
                <h3 class="pc-schedule-row__title">{{ $schedule->title }}</h3>
                @if ($showPosyandu && $schedule->posyandu)
                    <div class="pc-schedule-row__sub">
                        @if ($schedule->posyandu->slug ?? null)
                            <a href="{{ route('public.posyandu.show', $schedule->posyandu->slug) }}">{{ $schedule->posyandu->name }}</a>
                        @else
                            {{ $schedule->posyandu->name }}
                        @endif
                    </div>
                @elseif ($schedule->description)
                    <div class="pc-schedule-row__sub">{{ \Illuminate\Support\Str::limit($schedule->description, 120) }}</div>
                @endif
            </div>
            <div class="pc-schedule-row__meta">
                <span class="pc-meta"><x-icon name="clock" size="16" /> {{ $schedule->timeRange() }} WIB</span>
                <span class="pc-meta"><x-icon name="map-pin" size="16" /> {{ $schedule->location }}</span>
            </div>
            <div class="pc-schedule-row__stamp"><x-stamp :status="$schedule->status" /></div>
        </article>
    @endforeach
</div>
