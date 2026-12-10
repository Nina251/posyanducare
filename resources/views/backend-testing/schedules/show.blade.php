@extends('backend-testing.layout')
@section('title', $schedule->title)
@section('content')
<h1 class="h3">{{ $schedule->title }}</h1>
<dl class="row">
    <dt class="col-sm-3">Posyandu</dt><dd class="col-sm-9">{{ $schedule->posyandu->name }}</dd>
    <dt class="col-sm-3">Waktu</dt><dd class="col-sm-9">{{ $schedule->date->translatedFormat('l, d F Y') }} · {{ $schedule->timeRange() }}</dd>
    <dt class="col-sm-3">Lokasi</dt><dd class="col-sm-9">{{ $schedule->location }}</dd>
    <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $schedule->description }}</dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $schedule->status->label() }} · {{ $schedule->publication_status->label() }}</dd>
    <dt class="col-sm-3">Dibuat / diubah oleh</dt><dd class="col-sm-9">{{ $schedule->creator?->name ?? '—' }} / {{ $schedule->editor?->name ?? '—' }}</dd>
</dl>
<div class="d-flex gap-2">
    <a class="btn btn-outline-primary" href="{{ route($routePrefix.'.jadwal.edit', $schedule) }}">Ubah</a>
    @can('delete', $schedule)
        <form method="POST" action="{{ route('admin.jadwal.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger">Hapus</button>
        </form>
    @endcan
</div>
@endsection
