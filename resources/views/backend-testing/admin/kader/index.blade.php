@extends('backend-testing.layout')
@section('title', 'Kelola Kader')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Kelola Kader</h1>
    <a class="btn btn-success" href="{{ route('admin.kader.create') }}">Tambah Kader</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="search" placeholder="Cari nama atau email" value="{{ $filters['search'] }}"></div>
    <div class="col-md-3"><select class="form-select" name="posyandu_id"><option value="">Semua Posyandu</option>@foreach ($posyanduOptions as $p)<option value="{{ $p->id }}" @selected($filters['posyandu_id'] === (string) $p->id)>{{ $p->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><select class="form-select" name="status"><option value="">Semua status</option><option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option><option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option></select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<table class="table table-sm bg-white">
    <thead><tr><th>Nama</th><th>Email</th><th>Posyandu</th><th>Status</th><th>Login terakhir</th><th></th></tr></thead>
    <tbody>
    @forelse ($kaders as $k)
        <tr>
            <td><a href="{{ route('admin.kader.show', $k) }}">{{ $k->name }}</a></td>
            <td>{{ $k->email }}</td>
            <td>{{ $k->posyandu?->name }}</td>
            <td>{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td>{{ $k->last_login_at?->diffForHumans() ?? 'Belum pernah' }}</td>
            <td><a href="{{ route('admin.kader.edit', $k) }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-muted">Tidak ada kader yang cocok.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $kaders->links('pagination::bootstrap-5') }}
@endsection
