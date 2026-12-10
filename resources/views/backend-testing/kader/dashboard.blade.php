@extends('backend-testing.layout')
@section('title', 'Dashboard Kader')
@section('content')
<h1 class="h3">Dashboard Kader</h1>
<div class="card card-body mb-3">
    <div class="small text-muted">Posyandu Anda</div>
    <div class="fs-5" data-stat="posyandu-name">{{ $posyandu?->name }}</div>
    <div class="small">{{ $posyandu?->regionLabel() }} · {{ $posyandu?->is_active ? 'Aktif' : 'Nonaktif' }}</div>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Total jadwal</div><div class="fs-3" data-stat="schedule-total">{{ $schedule['total'] }}</div></div></div>
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Jadwal akan datang</div><div class="fs-3" data-stat="schedule-upcoming">{{ $schedule['upcoming'] }}</div><div class="small">{{ $schedule['upcoming_draft'] }} masih draf</div></div></div>
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Total layanan</div><div class="fs-3" data-stat="service-total">{{ $service['total'] }}</div><div class="small">{{ $service['active'] }} aktif</div></div></div>
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Kegiatan berikutnya</div><div>{{ $next_schedule ? $next_schedule->title.' — '.$next_schedule->date->translatedFormat('d M Y') : 'Belum ada' }}</div></div></div>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <h2 class="h5">Jadwal mendatang</h2>
        <ul class="small">
            @forelse ($upcoming as $s)
                <li><a href="{{ route('kader.jadwal.show', $s) }}">{{ $s->title }}</a> — {{ $s->date->translatedFormat('d M Y') }} {{ $s->timeRange() }}</li>
            @empty
                <li class="text-muted">Belum ada jadwal mendatang.</li>
            @endforelse
        </ul>
    </div>
    <div class="col-md-6">
        <h2 class="h5">Aktivitas Posyandu</h2>
        <ul class="small">
            @forelse ($activities as $log)
                <li>{{ \App\Services\ActivityLogService::sentence($log) }}</li>
            @empty
                <li class="text-muted">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
