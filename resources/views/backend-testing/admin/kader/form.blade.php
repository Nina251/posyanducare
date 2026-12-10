@extends('backend-testing.layout')
@section('title', $kader->exists ? 'Ubah Kader' : 'Tambah Kader')
@section('content')
<h1 class="h3">{{ $kader->exists ? 'Ubah Kader' : 'Tambah Kader' }}</h1>
<form method="POST" action="{{ $kader->exists ? route('admin.kader.update', $kader) : route('admin.kader.store') }}" class="card card-body">
    @csrf
    @if ($kader->exists) @method('PUT') @endif
    @include('backend-testing.partials.field', ['name' => 'name', 'label' => 'Nama lengkap', 'value' => $kader->name])
    @include('backend-testing.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $kader->email])
    <div class="mb-3">
        <label class="form-label" for="password">{{ $kader->exists ? 'Password baru (kosongkan bila tidak diubah)' : 'Password awal' }}</label>
        <input class="form-control" type="password" id="password" name="password" autocomplete="new-password">
        <div class="form-text">Minimal 8 karakter, kombinasi huruf dan angka.</div>
    </div>
    @include('backend-testing.partials.select', ['name' => 'posyandu_id', 'label' => 'Posyandu penugasan', 'placeholder' => 'Pilih Posyandu', 'options' => $posyanduOptions->mapWithKeys(fn ($p) => [$p->id => $p->name.($p->is_active ? '' : ' (nonaktif)')])->all(), 'value' => $kader->posyandu_id])
    @include('backend-testing.partials.select', ['name' => 'is_active', 'label' => 'Status akun', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif'], 'value' => $kader->is_active ? '1' : '0'])
    <p class="small text-muted">Peran akun otomatis "Kader". Kader tidak dapat mengubah penugasannya sendiri.</p>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
