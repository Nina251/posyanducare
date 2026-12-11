@props(['date'])
{{-- Sel tanggal tabel jadwal: angka besar + hari & bulan; Minggu merah. --}}
<span @class(['date-cell', 'is-sunday' => $date->isSunday()])>
    <strong>{{ $date->format('j') }}</strong>
    <small>{{ $date->translatedFormat('l') }}<br>{{ $date->translatedFormat('M Y') }}</small>
</span>
