@extends('backend-testing.layout')
@section('title', 'Akun')
@section('content')
<h1 class="h3">Akun Saya</h1>
<div class="row g-4">
    <div class="col-md-6">
        <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data" class="card card-body">
            @csrf @method('PUT')
            <h2 class="h5">Profil</h2>
            @if ($user->avatar_path)
                <img src="{{ \App\Support\ImageStorage::url($user->avatar_path) }}" alt="Foto profil" width="80" class="mb-2 rounded">
            @endif
            @include('backend-testing.partials.field', ['name' => 'name', 'label' => 'Nama', 'value' => $user->name])
            @if ($user->isAdmin())
                @include('backend-testing.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email])
            @else
                <p class="mb-1"><strong>Email:</strong> {{ $user->email }} <span class="text-muted small">(hanya dapat diubah Admin)</span></p>
                <p><strong>Posyandu:</strong> {{ $user->posyandu?->name }} <span class="text-muted small">(penugasan diatur Admin)</span></p>
            @endif
            <div class="mb-3">
                <label class="form-label" for="avatar">Foto profil (JPG/PNG, maks 1 MB)</label>
                <input class="form-control" type="file" id="avatar" name="avatar" accept="image/jpeg,image/png">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remove_avatar" value="1" id="remove_avatar">
                <label class="form-check-label" for="remove_avatar">Hapus foto</label>
            </div>
            <button class="btn btn-success">Simpan profil</button>
        </form>
    </div>
    <div class="col-md-6">
        <form method="POST" action="{{ route('account.password') }}" class="card card-body">
            @csrf @method('PUT')
            <h2 class="h5">Ubah password</h2>
            @foreach (['current_password' => 'Password saat ini', 'password' => 'Password baru', 'password_confirmation' => 'Konfirmasi password baru'] as $field => $label)
                <div class="mb-3">
                    <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                    <input class="form-control" type="password" id="{{ $field }}" name="{{ $field }}">
                </div>
            @endforeach
            <p class="small text-muted">Minimal 8 karakter, kombinasi huruf dan angka.</p>
            <button class="btn btn-success">Simpan password</button>
        </form>
    </div>
</div>
@endsection
