@extends('backend-testing.layout')
@section('title', 'Kelola Posyandu')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Kelola Posyandu</h1>
    <a class="btn btn-success" href="{{ route('admin.posyandu.create') }}">Tambah Posyandu</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="search" placeholder="Cari nama Posyandu" value="{{ $filters['search'] }}"></div>
    <div class="col-md-3"><select class="form-select" name="city"><option value="">Semua kota</option>@foreach ($cities as $c)<option @selected($filters['city'] === $c)>{{ $c }}</option>@endforeach</select></div>
    <div class="col-md-3"><select class="form-select" name="status"><option value="">Semua status</option><option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option><option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option></select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<table class="table table-sm bg-white">
    <thead><tr><th>Nama</th><th>Wilayah</th><th>Kader</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($posyandus as $p)
        <tr>
            <td><a href="{{ route('admin.posyandu.show', $p) }}">{{ $p->name }}</a></td>
            <td>{{ $p->village }}, {{ $p->district }}, {{ $p->city }}</td>
            <td>{{ $p->kaders_count }}</td>
            <td>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td><a href="{{ route('admin.posyandu.edit', $p) }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted">Tidak ada Posyandu yang cocok.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $posyandus->links('pagination::bootstrap-5') }}
@endsection
