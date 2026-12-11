@props(['weeks', 'month', 'prevUrl' => null, 'nextUrl' => null, 'linkDays' => false, 'dayUrl' => '', 'legend' => 'Hari Posyandu', 'elevated' => false])
{{-- Kalender bulanan "Kalender Warga": lingkaran merah = ada kegiatan, sel kuning = hari ini. --}}
<div {{ $attributes->class(['pc-calendar', 'is-elevated' => $elevated]) }}>
    <div class="pc-calendar__head">
        <div>
            <h2 class="pc-calendar__month">{{ $month->translatedFormat('F') }}</h2>
            <span class="pc-calendar__year">{{ $month->year }}</span>
        </div>
        @if ($prevUrl || $nextUrl)
            <div class="pc-calendar__nav">
                <a href="{{ $prevUrl }}" aria-label="Bulan sebelumnya"><x-icon name="chevron-left" size="18" /></a>
                <a href="{{ $nextUrl }}" aria-label="Bulan berikutnya"><x-icon name="chevron-right" size="18" /></a>
            </div>
        @endif
    </div>
    <table>
        <caption class="visually-hidden">Kalender kegiatan Posyandu {{ $month->translatedFormat('F Y') }}</caption>
        <thead>
            <tr>
                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $i => $dow)
                    <th scope="col" @class(['is-sunday' => $i === 6])>{{ $dow }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($weeks as $week)
                <tr>
                    @foreach ($week as $day)
                        @php
                            $hasEvent = $day['count'] > 0 && $day['in_month'];
                            $label = $day['date']->translatedFormat('l, j F Y').($hasEvent ? ", {$day['count']} kegiatan" : '').($day['is_today'] ? ' (hari ini)' : '');
                        @endphp
                        <td @class([
                            'is-out' => ! $day['in_month'],
                            'is-sunday' => $day['date']->isSunday(),
                            'is-today' => $day['is_today'],
                            'has-event' => $hasEvent,
                        ])>
                            @if ($linkDays && $hasEvent)
                                <a class="pc-calendar__cell" href="{{ $dayUrl }}#tgl-{{ $day['date']->format('Y-m-d') }}" aria-label="{{ $label }}">
                            @else
                                <span class="pc-calendar__cell" @if ($day['in_month']) aria-label="{{ $label }}" @else aria-hidden="true" @endif>
                            @endif
                                <span class="pc-calendar__num" aria-hidden="true">{{ $day['date']->day }}</span>
                                @if ($hasEvent && $day['count'] > 1)
                                    <span class="pc-calendar__count" aria-hidden="true">{{ $day['count'] }}</span>
                                @endif
                                @if ($day['is_today'])
                                    <span class="pc-calendar__today" aria-hidden="true">Hari ini</span>
                                @endif
                            @if ($linkDays && $hasEvent)
                                </a>
                            @else
                                </span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="pc-calendar__legend">
        <span class="d-inline-flex align-items-center gap-2"><span class="legend-ring"></span> {{ $legend }}</span>
        <span class="d-inline-flex align-items-center gap-2"><span class="legend-today"></span> Hari ini</span>
        @if (config('posyanducare.demo_mode'))
            <span class="ms-auto">Data demonstrasi</span>
        @endif
    </div>
</div>
