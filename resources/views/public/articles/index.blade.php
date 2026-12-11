@extends('layouts.public')

@section('title', 'Edukasi kesehatan balita')

@php
    $base = array_filter($filters, fn ($v) => $v !== null && $v !== '');
    $categories = ['' => 'Semua'] + collect(\App\Enums\ArticleCategory::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    $isFiltered = $base !== [];
@endphp

@section('content')
    <x-page-head title="Edukasi kesehatan balita" lead="Bacaan singkat tentang KMS, gizi, dan perkembangan anak, lengkap dengan sumber rujukannya." :crumbs="['Edukasi' => null]" />

    @if ($featured && ! $isFiltered && $articles->onFirstPage())
        <section class="pc-section">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-7 pe-lg-5">
                        <a href="{{ route('public.artikel.show', $featured->slug) }}" aria-hidden="true" tabindex="-1"><x-thumb :article="$featured" style="aspect-ratio:646/444" /></a>
                    </div>
                    <div class="col-lg-5">
                        <div class="pc-article-card__meta mt-0">
                            <span class="pc-chip is-mint">{{ $featured->category->label() }}</span>
                            <time datetime="{{ $featured->published_at?->toDateString() }}">{{ $featured->published_at?->translatedFormat('j F Y') }}</time>
                        </div>
                        <h2 class="pc-h1" style="font-size:clamp(2rem,2vw + 1.2rem,2.75rem)"><a href="{{ route('public.artikel.show', $featured->slug) }}" class="text-reset">{{ $featured->title }}</a></h2>
                        <p class="mt-3 mb-4" style="color:#3F3F3C">{{ $featured->excerpt }}</p>
                        <a href="{{ route('public.artikel.show', $featured->slug) }}" class="pc-link-arrow">Baca artikel <x-icon name="arrow-right" size="16" /><span class="visually-hidden">: {{ $featured->title }}</span></a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="pc-section is-alt" style="padding-top:4rem">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <nav class="pc-pills" aria-label="Kategori artikel">
                    @foreach ($categories as $value => $label)
                        @php($active = (string) ($filters['category'] ?? '') === (string) $value)
                        <a href="{{ route('public.artikel.index', array_filter(array_merge($base, ['category' => $value]))) }}"
                           @class(['pc-pill', 'is-active' => $active]) @if ($active) aria-current="true" @endif style="font-size:.8125rem;padding:.35rem .8rem">{{ $label }}</a>
                    @endforeach
                </nav>
                <form method="get" action="{{ route('public.artikel.index') }}" role="search" style="min-width:min(340px,100%)">
                    @if ($filters['category'])<input type="hidden" name="category" value="{{ $filters['category'] }}">@endif
                    <label for="f-search" class="visually-hidden">Cari artikel</label>
                    <div class="pc-input-icon">
                        <x-icon name="search" size="18" />
                        <input id="f-search" type="search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Cari artikel" maxlength="100">
                    </div>
                </form>
            </div>

            @if ($articles->total() === 0)
                <x-empty-state title="Artikel tidak ditemukan" :reset-url="route('public.artikel.index')">
                    Coba kata kunci lain atau pilih kategori yang berbeda.
                </x-empty-state>
            @else
                <div class="row g-4 gy-5">
                    @foreach ($articles as $article)
                        <div class="col-md-6 col-lg-4"><x-article-card :article="$article" /></div>
                    @endforeach
                </div>
                <x-pagination :paginator="$articles" class="mt-5" />
            @endif

            <x-disclaimer class="mt-5" />
        </div>
    </section>
@endsection
