@extends('layouts.panel')
@php
    $isAdmin = $user->isAdmin();
    $title = $isAdmin ? 'Pengaturan akun' : 'Profil';
    $crumbs = [$isAdmin ? 'Pengaturan Akun' : 'Profil' => null];
    $invalid = fn (string $field) => $errors->has($field) ? 'is-invalid' : '';
@endphp
@section('title', $title)

@section('content')
    <x-panel.title :title="$title" lead="Perbarui data diri dan password Anda." />

    <div class="row g-4 align-items-start">
        <div class="col-xl-8">
            <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data" class="pc-card mb-4" novalidate>
                @csrf
                @method('PUT')
                <div class="pc-card__head"><h2>Data diri</h2></div>
                <div class="pc-card__body">
                    <div class="d-flex gap-3 align-items-center mb-4 flex-wrap">
                        <x-avatar :user="$user" large />
                        <div>
                            <strong class="d-block">Foto profil</strong>
                            <span class="small text-body-secondary d-block mb-2">JPG atau PNG persegi, maks. 1 MB.</span>
                            <label for="avatar" class="btn btn-sm btn-outline-ink"><x-icon name="upload" size="16" /> <span data-thumb-file-name>Unggah foto</span></label>
                            <input type="file" class="visually-hidden" id="avatar" name="avatar" accept="image/jpeg,image/png" data-thumb-file>
                            @if ($user->avatar_path)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_avatar" value="1" id="remove_avatar">
                                    <label class="form-check-label small" for="remove_avatar">Hapus foto, pakai inisial</label>
                                </div>
                            @endif
                            @error('avatar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <x-panel.field name="name" label="Nama" required>
                        <input type="text" class="form-control {{ $invalid('name') }}" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" autocomplete="name" required>
                    </x-panel.field>

                    @if ($isAdmin)
                        <x-panel.field name="email" label="Email" required>
                            <input type="email" class="form-control {{ $invalid('email') }}" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                        </x-panel.field>
                    @else
                        <x-panel.field name="email_readonly" label="Email" required help="Email login hanya dapat diubah oleh Admin.">
                            <input type="email" class="form-control bg-body-secondary" id="email_readonly" value="{{ $user->email }}" readonly aria-readonly="true">
                        </x-panel.field>
                        <p class="form-label mb-2">Posyandu tempat bertugas</p>
                        <div class="pc-lockbox mb-3">
                            <x-icon name="lock" size="18" />
                            <div>
                                <strong>{{ $user->posyandu?->name ?? 'Belum ditugaskan' }}</strong>
                                @if ($user->posyandu)Kel. {{ $user->posyandu->village }}, Kec. {{ $user->posyandu->district }}. @endif Penugasan hanya dapat diubah oleh Admin.
                            </div>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary"><x-icon name="check" size="18" /> Simpan data diri</button>
                </div>
            </form>

            <form method="POST" action="{{ route('account.password') }}" class="pc-card" novalidate>
                @csrf
                @method('PUT')
                <div class="pc-card__head"><h2>Ubah password</h2></div>
                <div class="pc-card__body">
                    <x-panel.field name="current_password" label="Password saat ini" required>
                        <input type="password" class="form-control {{ $invalid('current_password') }}" id="current_password" name="current_password" autocomplete="current-password" required>
                    </x-panel.field>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <x-panel.field name="password" label="Password baru" required class="mb-0">
                                <input type="password" class="form-control {{ $invalid('password') }}" id="password" name="password" autocomplete="new-password" required>
                            </x-panel.field>
                        </div>
                        <div class="col-md-6">
                            <x-panel.field name="password_confirmation" label="Ulangi password baru" required class="mb-0">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                            </x-panel.field>
                        </div>
                    </div>
                    <p class="form-text mb-3">Minimal 8 karakter, campur huruf dan angka.</p>
                    <button type="submit" class="btn btn-ink"><x-icon name="lock" size="18" /> Perbarui password</button>
                </div>
            </form>
        </div>

        <div class="col-xl-4">
            <section class="pc-card" aria-labelledby="info-akun">
                <div class="pc-card__head"><h2 id="info-akun">Informasi akun</h2></div>
                <div class="pc-card__body pt-1">
                    <x-panel.kv :rows="[
                        'Peran' => $user->role->label(),
                        'Hak akses' => $isAdmin
                            ? 'Seluruh Posyandu, akun kader, jadwal, layanan, dan artikel'
                            : 'Jadwal dan layanan '.($user->posyandu?->name ?? 'Posyandu penugasan').': lihat, tambah, ubah',
                    ]">
                        <div>
                            <dt>Status</dt>
                            <dd><span @class(['pc-dot', 'is-on' => $user->is_active, 'is-off' => ! $user->is_active])>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></dd>
                        </div>
                        <div>
                            <dt>Aktif sejak</dt>
                            <dd>{{ $user->created_at?->translatedFormat('j F Y') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt>Login terakhir</dt>
                            <dd>{{ $user->last_login_at ? $user->last_login_at->translatedFormat('j F Y, H.i').' WIB' : '—' }}</dd>
                        </div>
                    </x-panel.kv>
                </div>
            </section>
        </div>
    </div>
@endsection
