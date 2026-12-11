@extends('layouts.public')
{{-- Halaman galat memakai layout publik + pola empty state (tanpa elemen visual baru). Tidak menampilkan detail teknis. --}}
@section('content')
    <section class="pc-section">
        <div class="container" style="max-width: 40rem">
            <div class="pc-empty py-5">
                <img src="{{ asset('images/empty-calendar.svg') }}" alt="" class="pc-empty-illus" width="104" height="96">
                <p class="pc-eyebrow mb-1">Kode {{ $code }}</p>
                <h1 class="pc-h2 mb-0">@yield('heading')</h1>
                <p>@yield('message')</p>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    @auth
                        @php $home = auth()->user()->isAdmin() ? route('admin.dashboard') : route('kader.dashboard'); @endphp
                        <a href="{{ $home }}" class="btn btn-primary">Kembali ke dashboard</a>
                    @else
                        <a href="{{ route('public.home') }}" class="btn btn-primary">Kembali ke beranda</a>
                    @endauth
                    <a href="{{ route('public.jadwal.index') }}" class="btn btn-outline-ink">Lihat jadwal</a>
                </div>
            </div>
        </div>
    </section>
@endsection
