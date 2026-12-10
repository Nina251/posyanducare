@extends('backend-testing.layout')
@section('title', 'Jadwal')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Jadwal Kegiatan</h1>
    <a class="btn btn-success" href="{{ route($routePrefix.'.jadwal.create') }}">Tambah Jadwal</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3"><input class="form-control" name="search" placeholder="Cari kegiatan" value="{{ $filters['search'] }}"></div>
    @if ($routePrefix === 'admin')
        <div class="col-md-2"><select class="form-select" name="posyandu_id"><option value="">Semua Posyandu</option>@foreach ($posyanduOptions as $p)<option value="{{ $p->id }}" @selected(($filters['posyandu_id'] ?? null) === (string) $p->id)>{{ $p->name }}</option>@endforeach</select></div>
    @endif
    <div class="col-md-2"><input class="form-control" type="month" name="month" value="{{ $filters['month'] }}"></div>
    <div class="col-md-2"><select class="form-select" name="status"><option value="">Semua status</option>@foreach (\App\Enums\ScheduleStatus::cases() as $st)<option value="{{ $st->value }}" @selected($filters['status'] === $st->value)>{{ $st->label() }}</option>@endforeach</select></div>
    <div class="col-md-2"><select class="form-select" name="publication"><option value="">Semua publikasi</option>@foreach (\App\Enums\PublicationStatus::cases() as $st)<option value="{{ $st->value }}" @selected($filters['publication'] === $st->value)>{{ $st->label() }}</option>@endforeach</select></div>
    <div class="col-md-1"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<table class="table table-sm bg-white">
    <thead><tr><th>Tanggal</th><th>Jam</th><th>Kegiatan</th><th>Posyandu</th><th>Status</th><th>Publikasi</th><th></th></tr></thead>
    <tbody>
    @forelse ($schedules as $s)
        <tr>
            <td>{{ $s->date->translatedFormat('d M Y') }}</td>
            <td>{{ $s->timeRange() }}</td>
            <td><a href="{{ route($routePrefix.'.jadwal.show', $s) }}">{{ $s->title }}</a></td>
            <td>{{ $s->posyandu->name }}</td>
            <td>{{ $s->status->label() }}</td>
            <td>{{ $s->publication_status->label() }}</td>
            <td><a href="{{ route($routePrefix.'.jadwal.edit', $s) }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-muted">Belum ada jadwal.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $schedules->links('pagination::bootstrap-5') }}
@endsection
