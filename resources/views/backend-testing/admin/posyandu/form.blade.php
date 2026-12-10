@extends('backend-testing.layout')
@section('title', $posyandu->exists ? 'Ubah Posyandu' : 'Tambah Posyandu')
@section('content')
<h1 class="h3">{{ $posyandu->exists ? 'Ubah Posyandu' : 'Tambah Posyandu' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $posyandu->exists ? route('admin.posyandu.update', $posyandu) : route('admin.posyandu.store') }}" class="card card-body">
    @csrf
    @if ($posyandu->exists) @method('PUT') @endif
    @include('backend-testing.partials.field', ['name' => 'name', 'label' => 'Nama Posyandu', 'value' => $posyandu->name])
    @include('backend-testing.partials.field', ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $posyandu->description])
    <div class="row">
        <div class="col-md-3">@include('backend-testing.partials.field', ['name' => 'province', 'label' => 'Provinsi', 'value' => $posyandu->province ?? 'Jawa Timur'])</div>
        <div class="col-md-3">@include('backend-testing.partials.field', ['name' => 'city', 'label' => 'Kota/Kabupaten', 'value' => $posyandu->city])</div>
        <div class="col-md-3">@include('backend-testing.partials.field', ['name' => 'district', 'label' => 'Kecamatan', 'value' => $posyandu->district])</div>
        <div class="col-md-3">@include('backend-testing.partials.field', ['name' => 'village', 'label' => 'Kelurahan', 'value' => $posyandu->village])</div>
    </div>
    <details class="mb-3 small"><summary>Referensi wilayah yang valid</summary><pre>{{ json_encode($regions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></details>
    @include('backend-testing.partials.field', ['name' => 'address', 'label' => 'Alamat lengkap', 'value' => $posyandu->address])
    @include('backend-testing.partials.field', ['name' => 'activity_location', 'label' => 'Lokasi kegiatan', 'value' => $posyandu->activity_location])
    @include('backend-testing.partials.field', ['name' => 'contact_email', 'label' => 'Kontak (email, opsional)', 'type' => 'email', 'value' => $posyandu->contact_email])
    @include('backend-testing.partials.field', ['name' => 'additional_info', 'label' => 'Informasi tambahan (opsional)', 'type' => 'textarea', 'value' => $posyandu->additional_info])
    <div class="row">
        <div class="col-md-6">@include('backend-testing.partials.field', ['name' => 'latitude', 'label' => 'Latitude (opsional)', 'value' => $posyandu->latitude])</div>
        <div class="col-md-6">@include('backend-testing.partials.field', ['name' => 'longitude', 'label' => 'Longitude (opsional)', 'value' => $posyandu->longitude])</div>
    </div>
    @include('backend-testing.partials.select', ['name' => 'is_active', 'label' => 'Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif'], 'value' => $posyandu->is_active ? '1' : '0'])
    <div class="mb-3">
        <label class="form-label" for="photo">Foto (JPG/PNG, maks 2 MB)</label>
        <input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png">
        @if ($posyandu->photo_path)
            <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="remove_photo"><label class="form-check-label" for="remove_photo">Hapus foto saat ini</label></div>
        @endif
    </div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
