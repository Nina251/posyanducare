@extends('layouts.public')

@section('title', $article->title)
@section('description', \Illuminate\Support\Str::limit($article->excerpt, 155))

@section('content')
    <section class="pc-page-head">
        <div class="container">
            <nav class="pc-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('public.home') }}">Beranda</a>
                <x-icon name="chevron-right" size="14" />
                <a href="{{ route('public.artikel.index') }}">Edukasi</a>
                <x-icon name="chevron-right" size="14" />
                <a href="{{ route('public.artikel.index', ['category' => $article->category->value]) }}">{{ $article->category->label() }}</a>
            </nav>
            <h1 class="pc-display" style="max-width:52rem;font-size:clamp(2.25rem,3vw + 1.2rem,3.6rem);line-height:1.02">{{ $article->title }}</h1>
            <p class="pc-lead mt-3 mb-3" style="max-width:38rem">{{ $article->excerpt }}</p>
            <div class="d-flex flex-wrap align-items-center gap-3 small pc-muted">
                <span class="pc-chip is-mint">{{ $article->category->label() }}</span>
                <span>Terbit {{ $article->published_at?->translatedFormat('j F Y') }}</span>
                @if ($article->updated_at && $article->published_at && $article->updated_at->toDateString() > $article->published_at->toDateString())
                    <span aria-hidden="true">·</span>
                    <span>Diperbarui {{ $article->updated_at->translatedFormat('j F Y') }}</span>
                @endif
                <span aria-hidden="true">·</span>
                <span>{{ $article->readingMinutes() }} menit membaca</span>
            </div>
        </div>
    </section>

    <section class="pc-section" style="padding-top:4rem">
        <div class="container">
            <div class="row gy-5">
                <article class="col-lg-8 pe-lg-5">
                    <x-thumb :article="$article" class="mb-5" style="aspect-ratio:824/412" />
                    <div class="pc-article-body">
                        {{-- Konten sudah disanitasi saat disimpan (ArticleContentSanitizer, NFR-SEC). --}}
                        {!! $article->content !!}
                    </div>
                    <x-disclaimer class="my-5" style="max-width:39rem" />
                    @if ($article->sourceList())
                        <div style="max-width:39rem;border-top:1.5px solid var(--pc-ink)" class="pt-3">
                            <h2 class="h6 fw-bold mb-3">Sumber rujukan</h2>
                            <ol class="pc-sources">
                                @foreach ($article->sourceList() as $source)
                                    <li>{{ $source }}</li>
                                @endforeach
                            </ol>
                            <p class="small pc-muted mb-0">Konten terakhir ditinjau pada {{ $article->updated_at?->translatedFormat('j F Y') }}.</p>
                        </div>
                    @endif
                </article>
                <aside class="col-lg-4">
                    <div class="position-sticky" style="top:6rem">
                        <div class="pc-card p-4 mb-4">
                            <h2 class="h6 fw-bold">Tanyakan langsung di Posyandu</h2>
                            <p class="small pc-muted">Kader dan bidan bisa menjelaskan isi Buku KIA anak Anda saat kegiatan berlangsung.</p>
                            <a href="{{ route('public.posyandu.index') }}" class="btn btn-primary w-100"><x-icon name="search" size="16" /> Cari Posyandu terdekat</a>
                        </div>
                        <a href="{{ route('public.artikel.index') }}" class="pc-link-arrow"><x-icon name="arrow-left" size="16" /> Kembali ke semua artikel</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="pc-section is-alt">
            <div class="container">
                <h2 class="pc-h1 mb-4">Artikel terkait</h2>
                <div class="row g-4">
                    @foreach ($related as $item)
                        <div class="col-md-6 col-lg-4"><x-article-card :article="$item" /></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
