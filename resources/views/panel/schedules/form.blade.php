@extends('layouts.panel')
@php
    $isAdmin = $routePrefix === 'admin';
    $editing = $schedule->exists;
    $title = $editing ? 'Ubah Jadwal' : 'Tambah Jadwal';
    $crumbs = ['Jadwal Posyandu' => route($routePrefix.'.jadwal.index'), $title => null];
    $close = $editing ? route($routePrefix.'.jadwal.show', $schedule) : route($routePrefix.'.jadwal.index');
    $invalid = fn (string $field) => $errors->has($field) ? 'is-invalid' : '';
    // Kader: Posyandu selalu dari akun login (backend), tidak pernah dari request.
    $ownPosyandu = $isAdmin ? null : auth()->user()->posyandu;
    $defaultLocation = $editing ? $schedule->location : ($ownPosyandu?->activity_location ?? '');
    $status = old('status', $schedule->status?->value ?? \App\Enums\ScheduleStatus::Upcoming->value);
    $publication = old('publication_status', $schedule->publication_status?->value ?? \App\Enums\PublicationStatus::Published->value);
@endphp
@section('title', $title)

@section('content')
    <x-panel.title title="Jadwal Posyandu" :lead="$isAdmin ? 'Kelola jadwal seluruh Posyandu.' : 'Jadwal kegiatan '.$ownPosyandu?->name.'.'" />
@endsection

@section('overlay')
    <x-panel.drawer :title="$title" :close="$close"
        :lead="$isAdmin ? 'Kolom bertanda * wajib diisi.' : ($ownPosyandu?->name ?? '')"
        :action="$editing ? route($routePrefix.'.jadwal.update', $schedule) : route($routePrefix.'.jadwal.store')"
        :method="$editing ? 'PUT' : 'POST'"
        submit="Simpan jadwal">

        @if ($isAdmin)
            <x-panel.field name="posyandu_id" label="Posyandu" required help="Lokasi kegiatan terisi otomatis dari data Posyandu yang dipilih.">
                <select class="form-select {{ $invalid('posyandu_id') }}" id="posyandu_id" name="posyandu_id" data-location-source="location" required>
                    <option value="">Pilih Posyandu</option>
                    @foreach ($posyanduOptions as $p)
                        <option value="{{ $p->id }}" data-location="{{ $p->activity_location }}" @selected((string) old('posyandu_id', $schedule->posyandu_id) === (string) $p->id)>{{ $p->name }}{{ $p->is_active ? '' : ' (nonaktif)' }}</option>
                    @endforeach
                </select>
            </x-panel.field>
        @else
            <div class="pc-lockbox mb-3">
                <x-icon name="lock" size="18" />
                <div>Posyandu: <strong class="d-inline">{{ $ownPosyandu?->name }}</strong>. Jadwal otomatis tercatat untuk Posyandu tempat Anda bertugas.</div>
            </div>
        @endif

        <x-panel.field name="title" label="Nama kegiatan" required>
            <input type="text" class="form-control {{ $invalid('title') }}" id="title" name="title" value="{{ old('title', $schedule->title) }}" placeholder="Contoh: Posyandu Balita Januari" maxlength="150" required>
        </x-panel.field>

        <x-panel.field name="date" label="Tanggal" required>
            <input type="date" class="form-control {{ $invalid('date') }}" id="date" name="date" value="{{ old('date', $schedule->date?->format('Y-m-d')) }}" required>
        </x-panel.field>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <x-panel.field name="start_time" label="Jam mulai" required class="mb-0">
                    <input type="time" class="form-control {{ $invalid('start_time') }}" id="start_time" name="start_time" value="{{ old('start_time', $schedule->start_time ? substr($schedule->start_time, 0, 5) : '08:00') }}" required>
                </x-panel.field>
            </div>
            <div class="col-6">
                <x-panel.field name="end_time" label="Jam selesai" required class="mb-0">
                    <input type="time" class="form-control {{ $invalid('end_time') }}" id="end_time" name="end_time" value="{{ old('end_time', $schedule->end_time ? substr($schedule->end_time, 0, 5) : '11:00') }}" required>
                </x-panel.field>
            </div>
        </div>

        <x-panel.field name="location" label="Lokasi kegiatan" required help="Terisi otomatis dari data Posyandu. Ubah bila kegiatan dipindah.">
            <input type="text" class="form-control {{ $invalid('location') }}" id="location" name="location" value="{{ old('location', $defaultLocation) }}" maxlength="150" required>
        </x-panel.field>

        <x-panel.field name="description" label="Deskripsi" required>
            <textarea class="form-control {{ $invalid('description') }}" id="description" name="description" rows="4" placeholder="Layanan yang tersedia dan hal yang perlu dibawa" required>{{ old('description', $schedule->description) }}</textarea>
        </x-panel.field>

        <div class="row g-3">
            <div class="col-sm-6">
                <x-panel.field name="status" label="Status kegiatan" required class="mb-0">
                    <select class="form-select {{ $invalid('status') }}" id="status" name="status" required>
                        @foreach (\App\Enums\ScheduleStatus::cases() as $case)
                            <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </x-panel.field>
            </div>
            <div class="col-sm-6">
                <x-panel.field name="publication_status" label="Status publikasi" required class="mb-0" help="Draf tidak tampil di situs publik.">
                    <select class="form-select {{ $invalid('publication_status') }}" id="publication_status" name="publication_status" required>
                        <option value="published" @selected($publication === 'published')>Terbit di situs publik</option>
                        <option value="draft" @selected($publication === 'draft')>Draf (belum tampil)</option>
                    </select>
                </x-panel.field>
            </div>
        </div>
    </x-panel.drawer>
@endsection
