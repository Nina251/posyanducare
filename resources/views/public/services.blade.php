@extends('layouts.public')

@section('title', 'Layanan Posyandu')

@php
    $base = array_filter($filters, fn ($v) => $v !== null && $v !== '');
    $categories = ['' => 'Semua kategori'] + collect(\App\Enums\ServiceCategory::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
@endphp

@section('content')
    <x-page-head title="Layanan Posyandu" lead="Setiap layanan dikaitkan dengan Posyandu yang menyediakannya. Pilih layanan untuk melihat persiapan dan lokasinya." :crumbs="['Layanan' => null]" />

    <section class="pc-section" style="padding-top:4rem">
        <div class="container">
            <form method="get" action="{{ route('public.layanan.index') }}" class="pc-filter mb-4" role="search">
                @if ($filters['category'])<input type="hidden" name="category" value="{{ $filters['category'] }}">@endif
                <div class="row g-3 align-items-end">
                    <div class="col-lg-6">
                        <label for="f-search" class="form-label">Cari layanan</label>
                        <div class="pc-input-icon">
                            <x-icon name="search" size="18" />
                            <input id="f-search" type="search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Contoh: imunisasi, vitamin A" maxlength="100">
                        </div>
                    </div>
                    <div class="col-sm-8 col-lg-4">
                        <label for="f-posyandu" class="form-label">Posyandu</label>
                        <select id="f-posyandu" name="posyandu_id" class="form-select" data-autosubmit>
                            <option value="">Semua Posyandu</option>
                            @foreach ($posyanduOptions as $option)
                                <option value="{{ $option->id }}" @selected((string) $filters['posyandu_id'] === (string) $option->id)>{{ $option->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary d-lg-none flex-grow-1"><x-icon name="search" size="16" /> Cari</button>
                        <button type="submit" class="visually-hidden">Terapkan filter</button>
                        <a href="{{ route('public.layanan.index') }}" class="btn btn-outline-ink flex-grow-1"><x-icon name="rotate-ccw" size="16" /> Reset</a>
                    </div>
                </div>
            </form>

            <nav class="pc-pills mb-4" aria-label="Kategori layanan">
                @foreach ($categories as $value => $label)
                    @php($active = (string) ($filters['category'] ?? '') === (string) $value)
                    <a href="{{ route('public.layanan.index', array_filter(array_merge($base, ['category' => $value]))) }}"
                       @class(['pc-pill', 'is-active' => $active]) @if ($active) aria-current="true" @endif style="font-size:.8125rem;padding:.35rem .8rem">{{ $label }}</a>
                @endforeach
            </nav>

            <p class="fw-semibold small mb-3" aria-live="polite">{{ $groups->count() }} jenis layanan</p>

            @if ($groups->isEmpty())
                <x-empty-state title="Layanan tidak ditemukan" :reset-url="route('public.layanan.index')">
                    Coba kata kunci lain atau pilih kategori yang berbeda.
                </x-empty-state>
            @else
                <div class="pc-service-grid">
                    @foreach ($groups as $group)
                        <x-service-tile :group="$group" :detailed="true" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
