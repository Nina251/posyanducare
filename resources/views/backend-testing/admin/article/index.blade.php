@extends('backend-testing.layout')
@section('title', 'Kelola Artikel')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Kelola Artikel</h1>
    <a class="btn btn-success" href="{{ route('admin.artikel.create') }}">Tulis Artikel</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="search" placeholder="Cari judul" value="{{ $filters['search'] }}"></div>
    <div class="col-md-3"><select class="form-select" name="category"><option value="">Semua kategori</option>@foreach (\App\Enums\ArticleCategory::cases() as $c)<option value="{{ $c->value }}" @selected($filters['category'] === $c->value)>{{ $c->label() }}</option>@endforeach</select></div>
    <div class="col-md-3"><select class="form-select" name="status"><option value="">Semua status</option>@foreach (\App\Enums\ArticleStatus::cases() as $c)<option value="{{ $c->value }}" @selected($filters['status'] === $c->value)>{{ $c->label() }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<table class="table table-sm bg-white">
    <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal terbit</th><th>Penulis</th><th></th></tr></thead>
    <tbody>
    @forelse ($articles as $a)
        <tr>
            <td><a href="{{ route('admin.artikel.show', $a) }}">{{ $a->title }}</a></td>
            <td>{{ $a->category->label() }}</td>
            <td>{{ $a->status->label() }}</td>
            <td>{{ $a->published_at?->translatedFormat('d M Y') ?? '—' }}</td>
            <td>{{ $a->author?->name }}</td>
            <td><a href="{{ route('admin.artikel.edit', $a) }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-muted">Belum ada artikel.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $articles->links('pagination::bootstrap-5') }}
@endsection
