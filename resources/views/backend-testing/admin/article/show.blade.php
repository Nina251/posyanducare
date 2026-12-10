@extends('backend-testing.layout')
@section('title', $article->title)
@section('content')
<h1 class="h3">{{ $article->title }} <span class="badge bg-{{ $article->isPublished() ? 'success' : 'secondary' }}">{{ $article->status->label() }}</span></h1>
<p class="text-muted">{{ $article->category->label() }} · {{ $article->published_at?->translatedFormat('d F Y') }} · {{ $article->author?->name }} · {{ $article->readingMinutes() }} menit baca</p>
<p class="lead">{{ $article->excerpt }}</p>
{{-- Konten sudah disanitasi allowlist saat disimpan (ArticleContentSanitizer). --}}
<div class="card card-body mb-3">{!! $article->content !!}</div>
<h2 class="h6">Sumber</h2>
<ul>@foreach ($article->sourceList() as $src)<li>{{ $src }}</li>@endforeach</ul>
<div class="d-flex gap-2">
    <a class="btn btn-outline-primary" href="{{ route('admin.artikel.edit', $article) }}">Ubah</a>
    @if ($article->status === \App\Enums\ArticleStatus::Published)
        <form method="POST" action="{{ route('admin.artikel.unpublish', $article) }}">@csrf @method('PATCH')<button class="btn btn-outline-secondary">Kembalikan ke draf</button></form>
    @else
        <form method="POST" action="{{ route('admin.artikel.publish', $article) }}">@csrf @method('PATCH')<button class="btn btn-outline-success">Terbitkan</button></form>
    @endif
    <form method="POST" action="{{ route('admin.artikel.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Hapus</button></form>
</div>
@endsection
