@extends('backend-testing.layout')
@section('title', $service->exists ? 'Ubah Layanan' : 'Tambah Layanan')
@section('content')
<h1 class="h3">{{ $service->exists ? 'Ubah Layanan' : 'Tambah Layanan' }}</h1>
<form method="POST" action="{{ $service->exists ? route($routePrefix.'.layanan.update', $service) : route($routePrefix.'.layanan.store') }}" class="card card-body">
    @csrf
    @if ($service->exists) @method('PUT') @endif
    @if ($routePrefix === 'admin')
        @include('backend-testing.partials.select', ['name' => 'posyandu_id', 'label' => 'Posyandu', 'placeholder' => 'Pilih Posyandu', 'options' => $posyanduOptions->pluck('name', 'id')->all(), 'value' => $service->posyandu_id])
    @else
        <p><strong>Posyandu:</strong> {{ auth()->user()->posyandu?->name }} <span class="small text-muted">(otomatis dari akun Anda)</span></p>
    @endif
    @include('backend-testing.partials.field', ['name' => 'name', 'label' => 'Nama layanan', 'value' => $service->name])
    @include('backend-testing.partials.select', ['name' => 'category', 'label' => 'Kategori', 'placeholder' => 'Pilih kategori', 'options' => collect(\App\Enums\ServiceCategory::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all(), 'value' => $service->category?->value])
    @include('backend-testing.partials.field', ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $service->description])
    @include('backend-testing.partials.field', ['name' => 'preparation', 'label' => 'Persiapan (opsional)', 'type' => 'textarea', 'value' => $service->preparation])
    @include('backend-testing.partials.select', ['name' => 'is_active', 'label' => 'Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif'], 'value' => $service->is_active ? '1' : '0'])
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
