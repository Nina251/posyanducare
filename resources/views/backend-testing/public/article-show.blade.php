@extends('backend-testing.layout')
@section('title', $article->title)
@section('content')
<article>
    <h1 class="h3">{{ $article->title }}</h1>
    <p class="text-muted small">{{ $article->category->label() }} · Terbit {{ $article->published_at->translatedFormat('d F Y') }} · Diperbarui {{ $article->updated_at?->translatedFormat('d F Y') }} · {{ $article->readingMinutes() }} menit baca</p>
    <p class="lead">{{ $article->excerpt }}</p>
    {{-- Konten disanitasi allowlist saat disimpan (ArticleContentSanitizer). --}}
    <div>{!! $article->content !!}</div>
    <h2 class="h6 mt-3">Sumber rujukan</h2>
    <ul class="small">@foreach ($article->sourceList() as $src)<li>{{ $src }}</li>@endforeach</ul>
    <div class="alert alert-info small">Artikel ini bersifat edukasi umum dan bukan pengganti konsultasi dengan tenaga kesehatan.</div>
</article>
<h2 class="h5">Artikel terkait</h2>
<ul>@forelse ($related as $r)<li><a href="{{ route('public.artikel.show', $r->slug) }}">{{ $r->title }}</a></li>@empty<li class="text-muted">Belum ada artikel terkait.</li>@endforelse</ul>
@endsection
