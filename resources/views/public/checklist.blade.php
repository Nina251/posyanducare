@extends('layouts.public')

@section('title', 'Checklist persiapan kunjungan')

@php($total = collect($groups)->sum(fn ($g) => count($g['items'])))

@section('content')
    <x-page-head title="Checklist persiapan kunjungan" lead="Centang barang yang sudah siap sebelum berangkat. Tersimpan di ponsel ini saja, tanpa login, dan bukan rekam medis." :crumbs="['Checklist' => null]">
        <x-slot:aside>
            <span class="d-none d-md-block text-red" aria-hidden="true">{{ \App\Support\Icon::svg('check', 104, 'pc-check-hero') }}</span>
        </x-slot:aside>
    </x-page-head>

    <section class="pc-section" style="padding-top:4rem">
        <div class="container">
            <div class="row gy-4">
                {{-- Status centang hanya disimpan di localStorage peramban (tidak dikirim ke server). --}}
                <div class="col-lg-8 pe-lg-5" data-checklist data-storage="localStorage">
                    @foreach ($groups as $group)
                        <fieldset class="pc-check-group row g-0 m-0">
                            <div class="col-2 col-md-1"><span class="pc-check-group__num" aria-hidden="true">{{ $loop->iteration }}</span></div>
                            <div class="col-10 col-md-11 ps-md-4">
                                <legend class="pc-h3 float-none mb-1" style="font-size:1.1875rem">{{ $group['title'] }}</legend>
                                <p class="small mb-3" style="color:#3F3F3C">{{ $group['description'] }}</p>
                                @foreach ($group['items'] as $item)
                                    <label class="pc-check-item" for="cek-{{ $item['key'] }}">
                                        <input class="form-check-input" type="checkbox" id="cek-{{ $item['key'] }}" data-check-key="{{ $item['key'] }}">
                                        <span>
                                            <strong>{{ $item['label'] }}</strong>
                                            @if ($item['hint'])<small>{{ $item['hint'] }}</small>@endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                    <div style="border-top:1px solid var(--pc-line)"></div>
                </div>
                <aside class="col-lg-4">
                    <div class="position-sticky" style="top:6rem">
                        <div class="pc-card p-4 mb-3">
                            <p class="mb-0" aria-live="polite">
                                <span class="pc-narrow" style="font-size:3rem;line-height:1" data-check-count-done>0</span><span class="pc-muted" style="font-size:1.5rem">/{{ $total }}</span>
                                <span class="visually-hidden" data-check-count>0/{{ $total }}</span>
                            </p>
                            <p class="small pc-muted mb-3">barang sudah disiapkan</p>
                            <div class="pc-progress mb-3" role="progressbar" aria-label="Kemajuan checklist" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="0" style="border:1.5px solid var(--pc-ink);height:.8rem"><span data-check-bar style="width:0"></span></div>
                            <button type="button" class="btn btn-outline-ink w-100 btn-sm py-2" data-check-reset><x-icon name="rotate-ccw" size="14" /> Reset checklist</button>
                        </div>
                        <div class="pc-callout is-yellow">
                            <x-icon name="bell" size="18" />
                            <div>
                                <strong class="d-block mb-1">Sebelum berangkat</strong>
                                <ul class="small mb-0 ps-3">
                                    @foreach (config('posyanducare.checklist_tips') as $tip)
                                        @php([$before, $after] = array_pad(explode('Jadwal', $tip, 2), 2, null))
                                        <li>
                                            {{ $before }}
                                            @if ($after !== null)
                                                <a href="{{ route('public.jadwal.index') }}" class="text-green text-decoration-underline">Jadwal</a>{{ $after }}
                                            @endif
                                        </li>

                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
