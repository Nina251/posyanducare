@extends('backend-testing.layout')
@section('title', 'Jadwal')
@section('content')
<h1 class="h3">Jadwal kegiatan — {{ $month->translatedFormat('F Y') }}</h1>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3"><input class="form-control" name="search" placeholder="Cari kegiatan/Posyandu" value="{{ $filters['search'] }}"></div>
    <div class="col-md-2"><select class="form-select" name="city"><option value="">Semua kota</option>@foreach ($regions['cities'] as $c)<option @selected($filters['city'] === $c)>{{ $c }}</option>@endforeach</select></div>
    <div class="col-md-3"><select class="form-select" name="posyandu_id"><option value="">Semua Posyandu</option>@foreach ($posyanduOptions as $p)<option value="{{ $p->id }}" @selected($filters['posyandu_id'] === (string) $p->id)>{{ $p->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><input class="form-control" type="month" name="month" value="{{ $month->format('Y-m') }}"></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Tampilkan</button></div>
</form>
<div class="mb-2">
    <a href="{{ request()->fullUrlWithQuery(['month' => $month->subMonth()->format('Y-m')]) }}">&laquo; Bulan sebelumnya</a> ·
    <a href="{{ request()->fullUrlWithQuery(['month' => $month->addMonth()->format('Y-m')]) }}">Bulan berikutnya &raquo;</a>
</div>
<table class="table table-bordered table-sm bg-white text-center small">
    <thead><tr>@foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $d)<th>{{ $d }}</th>@endforeach</tr></thead>
    <tbody>
    @foreach ($calendar as $week)
        <tr>@foreach ($week as $day)<td class="{{ $day['in_month'] ? '' : 'text-muted' }} {{ $day['is_today'] ? 'table-warning' : '' }}">{{ $day['date']->day }}@if ($day['count'])<br><span class="badge bg-success">{{ $day['count'] }}</span>@endif</td>@endforeach</tr>
    @endforeach
    </tbody>
</table>
<ul>
    @forelse ($schedules as $s)
        <li>{{ $s->date->translatedFormat('l, d M Y') }} {{ $s->timeRange() }} — {{ $s->title }} (<a href="{{ route('public.posyandu.show', $s->posyandu->slug) }}">{{ $s->posyandu->name }}</a>) [{{ $s->status->label() }}]</li>
    @empty
        <li class="text-muted">Tidak ada jadwal pada bulan ini.</li>
    @endforelse
</ul>
@endsection
