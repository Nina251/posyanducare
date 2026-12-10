@extends('backend-testing.layout')
@section('title', 'Layanan')
@section('content')
<h1 class="h3">Layanan Posyandu</h1>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="search" placeholder="Cari layanan" value="{{ $filters['search'] }}"></div>
    <div class="col-md-3"><select class="form-select" name="posyandu_id"><option value="">Semua Posyandu</option>@foreach ($posyanduOptions as $p)<option value="{{ $p->id }}" @selected($filters['posyandu_id'] === (string) $p->id)>{{ $p->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><select class="form-select" name="category"><option value="">Semua kategori</option>@foreach (\App\Enums\ServiceCategory::cases() as $c)<option value="{{ $c->value }}" @selected($filters['category'] === $c->value)>{{ $c->label() }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Cari</button></div>
</form>
@forelse ($groups as $g)
    <div class="card card-body mb-2">
        <h2 class="h6">{{ $g['name'] }} <span class="badge bg-light text-dark">{{ $g['category']->label() }}</span></h2>
        <p class="mb-1 small">{{ $g['description'] }}</p>
        @if ($g['preparation'])<p class="mb-1 small"><strong>Persiapan:</strong> {{ $g['preparation'] }}</p>@endif
        <p class="mb-0 small">Tersedia di: @foreach ($g['posyandus'] as $p)<a href="{{ route('public.posyandu.show', $p->slug) }}">{{ $p->name }}</a>@if (! $loop->last), @endif @endforeach</p>
    </div>
@empty
    <div class="alert alert-secondary">Tidak ada layanan yang cocok.</div>
@endforelse
@endsection
