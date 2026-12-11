@props(['date' => null])
{{-- Mini kalender: bulan (header hijau) + tanggal; merah bila Minggu; "belum" bila tidak ada jadwal. --}}
@if ($date)
    <span {{ $attributes->class(['pc-date-tile', 'is-sunday' => $date->isSunday()]) }} aria-hidden="true">
        <span class="pc-date-tile__month">{{ $date->translatedFormat('M') }}</span>
        <span class="pc-date-tile__day">{{ $date->day }}</span>
    </span>
@else
    <span {{ $attributes->class(['pc-date-tile', 'is-empty']) }} aria-hidden="true">
        <span class="pc-date-tile__month">–</span>
        <span class="pc-date-tile__day">belum</span>
    </span>
@endif
