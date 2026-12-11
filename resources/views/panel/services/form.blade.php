@extends('layouts.panel')
@php
    $isAdmin = $routePrefix === 'admin';
    $editing = $service->exists;
    $title = $editing ? 'Ubah Layanan' : 'Tambah Layanan';
    $crumbs = ['Informasi Layanan' => route($routePrefix.'.layanan.index'), $title => null];
    $close = $editing ? route($routePrefix.'.layanan.show', $service) : route($routePrefix.'.layanan.index');
    $invalid = fn (string $field) => $errors->has($field) ? 'is-invalid' : '';
    $ownPosyandu = $isAdmin ? null : auth()->user()->posyandu;
    $category = old('category', $service->category?->value);
    $active = (string) old('is_active', $service->is_active ? '1' : '0');
@endphp
@section('title', $title)

@section('content')
    <x-panel.title title="Informasi Layanan" :lead="$isAdmin ? 'Kelola layanan di setiap Posyandu.' : 'Layanan yang tersedia di '.$ownPosyandu?->name.'.'" />
@endsection

@section('overlay')
    <x-panel.drawer :title="$title" :close="$close"
        :lead="$isAdmin ? 'Kolom bertanda * wajib diisi.' : ($ownPosyandu?->name ?? '')"
        :action="$editing ? route($routePrefix.'.layanan.update', $service) : route($routePrefix.'.layanan.store')"
        :method="$editing ? 'PUT' : 'POST'"
        submit="Simpan layanan">

        @if ($isAdmin)
            <x-panel.field name="posyandu_id" label="Posyandu" required>
                <select class="form-select {{ $invalid('posyandu_id') }}" id="posyandu_id" name="posyandu_id" required>
                    <option value="">Pilih Posyandu</option>
                    @foreach ($posyanduOptions as $p)
                        <option value="{{ $p->id }}" @selected((string) old('posyandu_id', $service->posyandu_id) === (string) $p->id)>{{ $p->name }}{{ $p->is_active ? '' : ' (nonaktif)' }}</option>
                    @endforeach
                </select>
            </x-panel.field>
        @else
            <div class="pc-lockbox mb-3">
                <x-icon name="lock" size="18" />
                <div>Posyandu: <strong class="d-inline">{{ $ownPosyandu?->name }}</strong>. Layanan otomatis tercatat untuk Posyandu tempat Anda bertugas.</div>
            </div>
        @endif

        <x-panel.field name="name" label="Nama layanan" required help="Nama layanan tidak boleh sama dengan layanan lain di Posyandu yang sama.">
            <input type="text" class="form-control {{ $invalid('name') }}" id="name" name="name" value="{{ old('name', $service->name) }}" placeholder="Contoh: Penimbangan Balita" maxlength="150" required>
        </x-panel.field>

        <x-panel.field name="category" label="Kategori" required>
            <select class="form-select {{ $invalid('category') }}" id="category" name="category" required>
                <option value="">Pilih kategori</option>
                @foreach (\App\Enums\ServiceCategory::cases() as $c)
                    <option value="{{ $c->value }}" @selected($category === $c->value)>{{ $c->label() }}</option>
                @endforeach
            </select>
        </x-panel.field>

        <x-panel.field name="description" label="Deskripsi" required>
            <textarea class="form-control {{ $invalid('description') }}" id="description" name="description" rows="4" placeholder="Apa yang dilakukan dalam layanan ini" required>{{ old('description', $service->description) }}</textarea>
        </x-panel.field>

        <x-panel.field name="preparation" label="Persiapan" optional help="Hal yang perlu dibawa atau disiapkan keluarga.">
            <textarea class="form-control {{ $invalid('preparation') }}" id="preparation" name="preparation" rows="3" placeholder="Contoh: Bawa Buku KIA">{{ old('preparation', $service->preparation) }}</textarea>
        </x-panel.field>

        <x-panel.field name="is_active" label="Status" required help="Layanan nonaktif tidak tampil di situs publik.">
            <select class="form-select {{ $invalid('is_active') }}" id="is_active" name="is_active" style="max-width: 16rem">
                <option value="1" @selected($active === '1')>Aktif</option>
                <option value="0" @selected($active === '0')>Nonaktif</option>
            </select>
        </x-panel.field>
    </x-panel.drawer>
@endsection
