@extends('backend-testing.layout')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="h3 mb-3">Masuk Pengelola</h1>
        <p class="text-muted small">Khusus Admin dan Kader. Pengunjung tidak perlu login.</p>
        <form method="POST" action="{{ route('login.store') }}" class="card card-body">
            @csrf
            @include('backend-testing.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" autocomplete="current-password">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-success">Masuk</button>
        </form>
    </div>
</div>
@endsection
