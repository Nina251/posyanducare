@extends('backend-testing.layout')
@section('title', $posyandu->name)
@section('content')
<h1 class="h3">{{ $posyandu->name }}</h1>
<p>{{ $posyandu->regionLabel() }}</p>
<dl class="row">
    <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $posyandu->address }}</dd>
    <dt class="col-sm-3">Lokasi kegiatan</dt><dd class="col-sm-9">{{ $posyandu->activity_location }}</dd>
    <dt class="col-sm-3">Kontak</dt><dd class="col-sm-9">{{ $posyandu->contact_email ?? '—' }}</dd>
    <dt class="col-sm-3">Tentang</dt><dd class="col-sm-9">{{ $posyandu->description }}</dd>
    @if ($posyandu->additional_info)<dt class="col-sm-3">Info tambahan</dt><dd class="col-sm-9">{{ $posyandu->additional_info }}</dd>@endif
</dl>
<h2 class="h5">Jadwal mendatang</h2>
<ul>@forelse ($upcoming as $s)<li>{{ $s->date->translatedFormat('l, d M Y') }} {{ $s->timeRange() }} — {{ $s->title }} [{{ $s->status->label() }}]</li>@empty<li class="text-muted">Belum ada jadwal mendatang.</li>@endforelse</ul>
<h2 class="h5">Riwayat kegiatan</h2>
<ul>@forelse ($past as $s)<li>{{ $s->date->translatedFormat('d M Y') }} — {{ $s->title }}</li>@empty<li class="text-muted">Belum ada riwayat.</li>@endforelse</ul>
<h2 class="h5">Layanan</h2>
<ul>@forelse ($services as $s)<li>{{ $s->name }} ({{ $s->category->label() }})</li>@empty<li class="text-muted">Belum ada layanan.</li>@endforelse</ul>
@endsection
