@extends('backend-testing.layout')
@section('title', 'Cari Posyandu')
@section('content')
<h1 class="h3">Cari Posyandu</h1>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3"><input class="form-control" name="search" placeholder="Nama Posyandu" value="{{ $filters['search'] }}"></div>
    @foreach (['city' => ['cities', 'Semua kota'], 'district' => ['districts', 'Semua kecamatan'], 'village' => ['villages', 'Semua kelurahan']] as $field => [$key, $all])
        <div class="col-md-2"><select class="form-select" name="{{ $field }}"><option value="">{{ $all }}</option>@foreach ($regions[$key] as $opt)<option @selected($filters[$field] === $opt)>{{ $opt }}</option>@endforeach</select></div>
    @endforeach
    <div class="col-md-3"><button class="btn btn-success w-100">Cari</button></div>
</form>
<p class="small text-muted">{{ $posyandus->total() }} Posyandu ditemukan · {{ $mapPoints->count() }} memiliki titik peta.</p>
<div class="row g-3">
    @forelse ($posyandus as $p)
        <div class="col-md-4">
            <div class="card card-body h-100">
                <h2 class="h6"><a href="{{ route('public.posyandu.show', $p->slug) }}">{{ $p->name }}</a></h2>
                <div class="small">{{ $p->regionLabel() }}</div>
                <div class="small text-muted">Kegiatan berikutnya: {{ $p->nextPublicSchedule ? $p->nextPublicSchedule->date->translatedFormat('d M Y').' '.$p->nextPublicSchedule->timeRange() : 'belum dijadwalkan' }}</div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-secondary">Tidak ada Posyandu yang cocok dengan pencarian Anda.</div></div>
    @endforelse
</div>
<div class="mt-3">{{ $posyandus->links('pagination::bootstrap-5') }}</div>
@endsection
