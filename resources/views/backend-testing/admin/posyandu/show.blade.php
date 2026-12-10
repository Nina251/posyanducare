@extends('backend-testing.layout')
@section('title', $posyandu->name)
@section('content')
<h1 class="h3">{{ $posyandu->name }} <span class="badge bg-{{ $posyandu->is_active ? 'success' : 'secondary' }}">{{ $posyandu->is_active ? 'Aktif' : 'Nonaktif' }}</span></h1>
@if ($posyandu->photo_path)<img src="{{ \App\Support\ImageStorage::url($posyandu->photo_path) }}" alt="Foto {{ $posyandu->name }}" width="240" class="mb-3 rounded">@endif
<dl class="row">
    <dt class="col-sm-3">Wilayah</dt><dd class="col-sm-9">{{ $posyandu->regionLabel() }}</dd>
    <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $posyandu->address }}</dd>
    <dt class="col-sm-3">Lokasi kegiatan</dt><dd class="col-sm-9">{{ $posyandu->activity_location }}</dd>
    <dt class="col-sm-3">Kontak</dt><dd class="col-sm-9">{{ $posyandu->contact_email ?? '—' }}</dd>
    <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $posyandu->description }}</dd>
    <dt class="col-sm-3">Jumlah jadwal / layanan</dt><dd class="col-sm-9">{{ $posyandu->schedules_count }} / {{ $posyandu->services_count }}</dd>
</dl>
<h2 class="h5">Kader</h2>
<ul>@forelse ($posyandu->kaders as $k)<li>{{ $k->name }} ({{ $k->email }}) — {{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</li>@empty<li class="text-muted">Belum ada kader.</li>@endforelse</ul>
<div class="d-flex gap-2">
    <a class="btn btn-outline-primary" href="{{ route('admin.posyandu.edit', $posyandu) }}">Ubah</a>
    <form method="POST" action="{{ route('admin.posyandu.destroy', $posyandu) }}" onsubmit="return confirm('Hapus Posyandu ini?')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger">Hapus</button>
    </form>
</div>
<p class="small text-muted mt-2">Posyandu yang masih memiliki kader, jadwal, atau layanan tidak dapat dihapus — nonaktifkan saja.</p>
@endsection
