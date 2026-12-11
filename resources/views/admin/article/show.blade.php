@extends('layouts.panel')
@section('title', $article->title)
@php
    $crumbs = ['Artikel Edukasi' => route('admin.artikel.index'), \Illuminate\Support\Str::limit($article->title, 40) => null];
    $published = $article->status === \App\Enums\ArticleStatus::Published;
@endphp

@section('content')
    <div class="pc-page-title">
        <div>
            <a href="{{ route('admin.artikel.index') }}" class="pc-link-arrow mb-2 d-inline-flex"><x-icon name="arrow-left" size="16" /> Artikel Edukasi</a>
            <h1 class="pc-h1 mb-0">{{ $article->title }}</h1>
            <p>{{ $article->category->label() }} · {{ $article->readingMinutes() }} menit membaca</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if ($article->isPublished())
                <a href="{{ route('public.artikel.show', $article->slug) }}" class="btn btn-outline-ink"><x-icon name="external-link" size="18" /> Lihat di situs</a>
            @endif
            <a href="{{ route('admin.artikel.edit', $article) }}" class="btn btn-primary"><x-icon name="pencil" size="18" /> Ubah</a>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-xl-8">
            <article class="pc-card pc-card__body">
                <p class="pc-lead">{{ $article->excerpt }}</p>
                {{-- Konten sudah disanitasi allowlist saat disimpan (ArticleContentSanitizer). --}}
                <div class="pc-article-body">{!! $article->content !!}</div>
                <h2 class="pc-h3 mt-4">Sumber rujukan</h2>
                <ol class="pc-sources">
                    @foreach ($article->sourceList() as $source)<li>{{ $source }}</li>@endforeach
                </ol>
            </article>
        </div>
        <div class="col-xl-4">
            <section class="pc-card mb-3" aria-labelledby="publikasi">
                <div class="pc-card__head"><h2 id="publikasi">Publikasi</h2><x-stamp :status="$article->status" /></div>
                <div class="pc-card__body pt-1">
                    <x-thumb :article="$article" class="my-3" />
                    <x-panel.kv :rows="[
                        'Tanggal publikasi' => $article->published_at?->translatedFormat('j F Y'),
                        'Penulis' => $article->author?->name,
                        'Diperbarui' => $article->updated_at?->translatedFormat('j F Y, H.i'),
                    ]" />
                    <div class="d-flex gap-2 flex-wrap mt-3">
                        @if ($published)
                            <form method="POST" action="{{ route('admin.artikel.unpublish', $article) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-outline-ink">Kembalikan ke draf</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.artikel.publish', $article) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-primary"><x-icon name="check" size="18" /> Terbitkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            </section>
            @can('delete', $article)
                <section class="pc-card" aria-labelledby="zona-hapus">
                    <div class="pc-card__head"><h2 id="zona-hapus">Hapus artikel</h2></div>
                    <div class="pc-card__body">
                        <p class="small text-body-secondary">Untuk menyembunyikan sementara, kembalikan ke draf.</p>
                        <form method="POST" action="{{ route('admin.artikel.destroy', $article) }}" data-confirm="Hapus artikel ini? Tindakan ini tidak dapat dibatalkan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"><x-icon name="trash-2" size="18" /> Hapus artikel</button>
                        </form>
                    </div>
                </section>
            @endcan
        </div>
    </div>
@endsection
