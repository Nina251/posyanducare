@extends('layouts.base')

@section('title', 'Masuk Pengelola')

@section('body')
    <main id="konten" class="pc-login">
        <section class="pc-login__aside" aria-label="Tentang area pengelola">
            <a href="{{ route('public.home') }}" class="pc-brand"><img src="{{ asset('images/logo.svg') }}" alt="" width="34" height="34"> PosyanduCare</a>
            <p class="pc-display d-none d-lg-block" style="font-size:clamp(3rem,4vw + 1rem,4rem);line-height:1;max-width:20rem">
                Kalender Posyandu dirawat oleh <span style="color:var(--pc-yellow)">kader dan admin</span>.
            </p>
            <div class="d-none d-lg-block" style="max-width:27.5rem">
                <div class="pc-login__role d-flex gap-3 mb-3">
                    <x-icon name="shield-check" size="22" />
                    <span><strong>Admin</strong><small>Mengelola seluruh Posyandu, akun kader, jadwal, layanan, dan artikel.</small></span>
                </div>
                <div class="pc-login__role d-flex gap-3">
                    <x-icon name="users" size="22" />
                    <span><strong>Kader</strong><small>Memperbarui jadwal dan layanan Posyandu tempatnya bertugas.</small></span>
                </div>
            </div>
        </section>

        <section class="pc-login__main">
            <div class="pc-login__form">
                <a href="{{ route('public.home') }}" class="pc-link-arrow small mb-4"><x-icon name="arrow-left" size="16" /> Kembali ke situs</a>
                <h1 class="pc-h1" style="font-size:2.75rem">Masuk pengelola</h1>
                <p class="pc-muted mt-2 mb-4">Gunakan akun yang diberikan Admin. Halaman ini tidak menerima pendaftaran publik.</p>

                @if (session('status'))
                    <div class="pc-callout is-success mb-3" role="status"><x-icon name="circle-check" size="18" /><span>{{ session('status') }}</span></div>
                @endif
                @if ($errors->any())
                    <div class="pc-callout is-danger mb-3" role="alert"><x-icon name="circle-alert" size="18" /><span>{{ $errors->first() }}</span></div>
                @endif

                <form method="post" action="{{ route('login.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" @class(['form-control', 'is-invalid' => $errors->has('email')]) placeholder="nama@posyanducare.example" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="position-relative">
                            <input id="password" type="password" name="password" @class(['form-control pe-5', 'is-invalid' => $errors->has('password')]) autocomplete="current-password" required>
                            <button type="button" class="btn btn-icon position-absolute top-50 end-0 translate-middle-y me-1" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false">
                                <span data-when="hidden">{{ \App\Support\Icon::svg('eye', 18) }}</span>
                                <span data-when="shown" hidden>{{ \App\Support\Icon::svg('eye-off', 18) }}</span>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-4 small">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" @checked(old('remember'))>
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <span class="pc-muted">Lupa password? Hubungi Admin.</span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3">Login</button>
                </form>

                @if (config('posyanducare.demo_mode'))
                    <div class="pc-callout is-yellow mt-3 small">
                        <x-icon name="info" size="18" />
                        <span><strong>Akun demonstrasi.</strong> Admin: {{ config('posyanducare.seed.admin_email') }} · Kader: {{ config('posyanducare.demo_kader_email') }} · password: lihat berkas <code>.env</code> (SEED_*).</span>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection
