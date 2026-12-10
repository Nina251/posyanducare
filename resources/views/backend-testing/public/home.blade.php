@extends('backend-testing.layout')
@section('title', 'Beranda')
@section('content')
<h1 class="h3">Temukan Posyandu terdekat</h1>
<p><span data-stat="active-posyandu">{{ $active_posyandu_count }}</span> Posyandu aktif terdaftar.</p>
<form method="GET" action="{{ route('public.posyandu.index') }}" class="row g-2 mb-4">
    <div class="col-md-6"><input class="form-control" name="search" placeholder="Nama Posyandu"></div>
    <div class="col-md-4"><select class="form-select" name="city"><option value="">Semua kota</option>@foreach ($regions['cities'] as $c)<option>{{ $c }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Cari</button></div>
</form>
<h2 class="h5">Jadwal terdekat</h2>
<ul>
    @forelse ($upcoming_schedules as $s)
        <li>{{ $s->date->translatedFormat('d M Y') }} {{ $s->timeRange() }} — {{ $s->title }} ({{ $s->posyandu->name }})</li>
    @empty
        <li class="text-muted">Belum ada jadwal terbit.</li>
    @endforelse
</ul>
<h2 class="h5">Layanan</h2>
<ul>@foreach ($service_groups as $g)<li>{{ $g['name'] }} — {{ $g['category']->label() }} ({{ $g['posyandus']->count() }} Posyandu)</li>@endforeach</ul>
<h2 class="h5">Artikel terbaru</h2>
<ul>@forelse ($latest_articles as $a)<li><a href="{{ route('public.artikel.show', $a->slug) }}">{{ $a->title }}</a></li>@empty<li class="text-muted">Belum ada artikel.</li>@endforelse</ul>
@endsection
