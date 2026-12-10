@extends('backend-testing.layout')
@section('title', $service->name)
@section('content')
<h1 class="h3">{{ $service->name }}</h1>
<dl class="row">
    <dt class="col-sm-3">Posyandu</dt><dd class="col-sm-9">{{ $service->posyandu->name }}</dd>
    <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ $service->category->label() }}</dd>
    <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $service->description }}</dd>
    <dt class="col-sm-3">Persiapan</dt><dd class="col-sm-9">{{ $service->preparation ?? '—' }}</dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
</dl>
<div class="d-flex gap-2">
    <a class="btn btn-outline-primary" href="{{ route($routePrefix.'.layanan.edit', $service) }}">Ubah</a>
    @can('delete', $service)
        <form method="POST" action="{{ route('admin.layanan.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger">Hapus</button>
        </form>
    @endcan
</div>
@endsection
