@extends('backend-testing.layout')
@section('title', 'Edukasi')
@section('content')
<h1 class="h3">Edukasi kesehatan</h1>
@if ($featured)
    <div class="card card-body mb-3"><div class="small text-muted">Artikel unggulan</div><a class="fs-5" href="{{ route('public.artikel.show', $featured->slug) }}">{{ $featured->title }}</a><div>{{ $featured->excerpt }}</div></div>
@endif
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6"><input class="form-control" name="search" placeholder="Cari artikel" value="{{ $filters['search'] }}"></div>
    <div class="col-md-4"><select class="form-select" name="category"><option value="">Semua kategori</option>@foreach (\App\Enums\ArticleCategory::cases() as $c)<option value="{{ $c->value }}" @selected($filters['category'] === $c->value)>{{ $c->label() }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Cari</button></div>
</form>
<div class="row g-3">
    @forelse ($articles as $a)
        <div class="col-md-4"><div class="card card-body h-100">
            <div class="small text-muted">{{ $a->category->label() }} · {{ $a->published_at->translatedFormat('d M Y') }}</div>
            <a href="{{ route('public.artikel.show', $a->slug) }}">{{ $a->title }}</a>
            <div class="small">{{ $a->excerpt }}</div>
        </div></div>
    @empty
        <div class="col-12"><div class="alert alert-secondary">Tidak ada artikel yang cocok.</div></div>
    @endforelse
</div>
<div class="mt-3">{{ $articles->links('pagination::bootstrap-5') }}</div>
@endsection
