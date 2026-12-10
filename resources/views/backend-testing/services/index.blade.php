@extends('backend-testing.layout')
@section('title', 'Layanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Layanan Posyandu</h1>
    <a class="btn btn-success" href="{{ route($routePrefix.'.layanan.create') }}">Tambah Layanan</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="search" placeholder="Cari layanan" value="{{ $filters['search'] }}"></div>
    @if ($routePrefix === 'admin')
        <div class="col-md-3"><select class="form-select" name="posyandu_id"><option value="">Semua Posyandu</option>@foreach ($posyanduOptions as $p)<option value="{{ $p->id }}" @selected(($filters['posyandu_id'] ?? null) === (string) $p->id)>{{ $p->name }}</option>@endforeach</select></div>
    @endif
    <div class="col-md-3"><select class="form-select" name="category"><option value="">Semua kategori</option>@foreach (\App\Enums\ServiceCategory::cases() as $c)<option value="{{ $c->value }}" @selected($filters['category'] === $c->value)>{{ $c->label() }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<table class="table table-sm bg-white">
    <thead><tr><th>Nama</th><th>Kategori</th><th>Posyandu</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($services as $s)
        <tr>
            <td><a href="{{ route($routePrefix.'.layanan.show', $s) }}">{{ $s->name }}</a></td>
            <td>{{ $s->category->label() }}</td>
            <td>{{ $s->posyandu->name }}</td>
            <td>{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td><a href="{{ route($routePrefix.'.layanan.edit', $s) }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted">Belum ada layanan.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $services->links('pagination::bootstrap-5') }}
@endsection
