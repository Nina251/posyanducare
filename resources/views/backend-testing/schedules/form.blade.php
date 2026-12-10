@extends('backend-testing.layout')
@section('title', $schedule->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')
@section('content')
<h1 class="h3">{{ $schedule->exists ? 'Ubah Jadwal' : 'Tambah Jadwal' }}</h1>
<form method="POST" action="{{ $schedule->exists ? route($routePrefix.'.jadwal.update', $schedule) : route($routePrefix.'.jadwal.store') }}" class="card card-body">
    @csrf
    @if ($schedule->exists) @method('PUT') @endif
    @if ($routePrefix === 'admin')
        @include('backend-testing.partials.select', ['name' => 'posyandu_id', 'label' => 'Posyandu', 'placeholder' => 'Pilih Posyandu', 'options' => $posyanduOptions->pluck('name', 'id')->all(), 'value' => $schedule->posyandu_id])
    @else
        <p><strong>Posyandu:</strong> {{ auth()->user()->posyandu?->name }} <span class="small text-muted">(otomatis dari akun Anda)</span></p>
    @endif
    @include('backend-testing.partials.field', ['name' => 'title', 'label' => 'Nama kegiatan', 'value' => $schedule->title])
    <div class="row">
        <div class="col-md-4">@include('backend-testing.partials.field', ['name' => 'date', 'label' => 'Tanggal', 'type' => 'date', 'value' => $schedule->date?->format('Y-m-d')])</div>
        <div class="col-md-4">@include('backend-testing.partials.field', ['name' => 'start_time', 'label' => 'Jam mulai', 'type' => 'time', 'value' => $schedule->start_time ? substr($schedule->start_time, 0, 5) : ''])</div>
        <div class="col-md-4">@include('backend-testing.partials.field', ['name' => 'end_time', 'label' => 'Jam selesai', 'type' => 'time', 'value' => $schedule->end_time ? substr($schedule->end_time, 0, 5) : ''])</div>
    </div>
    @include('backend-testing.partials.field', ['name' => 'location', 'label' => 'Lokasi kegiatan', 'value' => $schedule->location])
    @include('backend-testing.partials.field', ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $schedule->description])
    <div class="row">
        <div class="col-md-6">@include('backend-testing.partials.select', ['name' => 'status', 'label' => 'Status kegiatan', 'options' => collect(\App\Enums\ScheduleStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all(), 'value' => $schedule->status?->value])</div>
        <div class="col-md-6">@include('backend-testing.partials.select', ['name' => 'publication_status', 'label' => 'Status publikasi', 'options' => collect(\App\Enums\PublicationStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all(), 'value' => $schedule->publication_status?->value ?? 'published'])</div>
    </div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
