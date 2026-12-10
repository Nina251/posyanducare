@extends('backend-testing.layout')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="h3">Dashboard Admin</h1>
<div class="row g-3 mb-4" id="stats">
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Posyandu aktif</div><div class="fs-3" data-stat="posyandu-active">{{ $posyandu['active'] }}</div><div class="small">dari {{ $posyandu['total'] }} ({{ $posyandu['inactive'] }} nonaktif)</div></div></div>
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Kader aktif</div><div class="fs-3" data-stat="kader-active">{{ $kader['active'] }}</div><div class="small">dari {{ $kader['total'] }} akun</div></div></div>
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Jadwal akan datang</div><div class="fs-3" data-stat="schedule-upcoming">{{ $schedule['upcoming'] }}</div><div class="small">{{ $schedule['next_seven_days'] }} dalam 7 hari · total {{ $schedule['total'] }}</div></div></div>
    <div class="col-md-3"><div class="card card-body"><div class="small text-muted">Artikel terbit</div><div class="fs-3" data-stat="article-published">{{ $article['published'] }}</div><div class="small">{{ $article['draft'] }} draf · total {{ $article['total'] }}</div></div></div>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <h2 class="h5">Sebaran Posyandu aktif per kecamatan</h2>
        @forelse ($per_district as $city => $rows)
            <h3 class="h6 mt-2">{{ $city }}</h3>
            <ul class="small">@foreach ($rows as $row)<li>{{ $row->district }}: {{ $row->total }}</li>@endforeach</ul>
        @empty
            <p class="text-muted">Belum ada Posyandu aktif.</p>
        @endforelse
        <h2 class="h5 mt-3">Jadwal terdekat</h2>
        <ul class="small">
            @forelse ($upcoming as $s)
                <li>{{ $s->date->translatedFormat('d M Y') }} {{ $s->timeRange() }} — {{ $s->title }} ({{ $s->posyandu->name }}) [{{ $s->publication_status->label() }}]</li>
            @empty
                <li class="text-muted">Tidak ada jadwal mendatang.</li>
            @endforelse
        </ul>
    </div>
    <div class="col-md-6">
        <h2 class="h5">Aktivitas terbaru</h2>
        <ul class="small">
            @forelse ($activities as $log)
                <li>{{ \App\Services\ActivityLogService::sentence($log) }} <span class="text-muted">· {{ $log->created_at?->diffForHumans() }}</span></li>
            @empty
                <li class="text-muted">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
