@extends('layouts.panel')
@php
    $editing = $kader->exists;
    $title = $editing ? 'Ubah Kader' : 'Tambah Kader';
    $crumbs = ['Data Kader' => route('admin.kader.index'), $title => null];
    $close = $editing ? route('admin.kader.show', $kader) : route('admin.kader.index');
    $invalid = fn (string $field) => $errors->has($field) ? 'is-invalid' : '';
    $active = (string) old('is_active', $kader->is_active ? '1' : '0');
@endphp
@section('title', $title)

@section('content')
    <x-panel.title title="Data Kader" lead="Kelola akun kader dan penugasannya. Satu akun kader hanya ditugaskan pada satu Posyandu." />
@endsection

@section('overlay')
    <x-panel.drawer :title="$title" :close="$close"
        :action="$editing ? route('admin.kader.update', $kader) : route('admin.kader.store')"
        :method="$editing ? 'PUT' : 'POST'"
        :submit="$editing ? 'Simpan perubahan' : 'Buat akun'">

        <x-panel.field name="name" label="Nama lengkap" required>
            <input type="text" class="form-control {{ $invalid('name') }}" id="name" name="name" value="{{ old('name', $kader->name) }}" maxlength="100" autocomplete="off" required>
        </x-panel.field>

        <x-panel.field name="email" label="Email" required help="Dipakai untuk login.">
            <input type="email" class="form-control {{ $invalid('email') }}" id="email" name="email" value="{{ old('email', $kader->email) }}" placeholder="nama@posyanducare.example" autocomplete="off" required>
        </x-panel.field>

        <x-panel.field name="password" :label="$editing ? 'Password baru' : 'Password awal'" :required="! $editing" :optional="$editing"
            :help="$editing ? 'Kosongkan bila tidak diubah. Minimal 8 karakter, campur huruf dan angka.' : 'Minimal 8 karakter. Minta kader menggantinya setelah login pertama.'">
            <input type="password" class="form-control {{ $invalid('password') }}" id="password" name="password" autocomplete="new-password" @unless ($editing) required @endunless>
        </x-panel.field>

        <x-panel.field name="posyandu_id" label="Posyandu penugasan" required help="Satu akun hanya untuk satu Posyandu. Mengganti pilihan akan memindahkan penugasan kader.">
            <select class="form-select {{ $invalid('posyandu_id') }}" id="posyandu_id" name="posyandu_id" required>
                <option value="">Pilih Posyandu</option>
                @foreach ($posyanduOptions as $p)
                    <option value="{{ $p->id }}" @selected((string) old('posyandu_id', $kader->posyandu_id) === (string) $p->id)>{{ $p->name }}{{ $p->is_active ? '' : ' (nonaktif)' }}</option>
                @endforeach
            </select>
        </x-panel.field>

        <x-panel.field name="is_active" label="Status akun" required help="Akun nonaktif tidak dapat login.">
            <select class="form-select {{ $invalid('is_active') }}" id="is_active" name="is_active" style="max-width: 16rem">
                <option value="1" @selected($active === '1')>Aktif</option>
                <option value="0" @selected($active === '0')>Nonaktif</option>
            </select>
        </x-panel.field>
    </x-panel.drawer>
@endsection
