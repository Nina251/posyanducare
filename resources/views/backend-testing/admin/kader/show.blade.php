@extends('backend-testing.layout')
@section('title', $kader->name)
@section('content')
<h1 class="h3">{{ $kader->name }}</h1>
<dl class="row">
    <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $kader->email }}</dd>
    <dt class="col-sm-3">Posyandu</dt><dd class="col-sm-9">{{ $kader->posyandu?->name }}</dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $kader->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
    <dt class="col-sm-3">Login terakhir</dt><dd class="col-sm-9">{{ $kader->last_login_at?->translatedFormat('d M Y H:i') ?? 'Belum pernah' }}</dd>
</dl>
<div class="d-flex gap-2">
    <a class="btn btn-outline-primary" href="{{ route('admin.kader.edit', $kader) }}">Ubah</a>
    <form method="POST" action="{{ route('admin.kader.destroy', $kader) }}" onsubmit="return confirm('Hapus akun kader ini?')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger">Hapus</button>
    </form>
</div>
@endsection
