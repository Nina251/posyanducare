@extends('backend-testing.layout')
@section('title', $article->exists ? 'Ubah Artikel' : 'Tulis Artikel')
@section('content')
<h1 class="h3">{{ $article->exists ? 'Ubah Artikel' : 'Tulis Artikel' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $article->exists ? route('admin.artikel.update', $article) : route('admin.artikel.store') }}" class="card card-body">
    @csrf
    @if ($article->exists) @method('PUT') @endif
    @include('backend-testing.partials.field', ['name' => 'title', 'label' => 'Judul', 'value' => $article->title])
    @include('backend-testing.partials.field', ['name' => 'excerpt', 'label' => 'Ringkasan (maks 220 karakter)', 'type' => 'textarea', 'rows' => 2, 'value' => $article->excerpt])
    @include('backend-testing.partials.field', ['name' => 'content', 'label' => 'Konten (HTML terbatas: h2, h3, p, ul, ol, li, strong, em, a, blockquote)', 'type' => 'textarea', 'rows' => 10, 'value' => $article->content])
    @include('backend-testing.partials.field', ['name' => 'sources', 'label' => 'Sumber referensi (satu per baris)', 'type' => 'textarea', 'value' => $article->sources])
    <div class="row">
        <div class="col-md-4">@include('backend-testing.partials.select', ['name' => 'category', 'label' => 'Kategori', 'placeholder' => 'Pilih kategori', 'options' => collect(\App\Enums\ArticleCategory::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all(), 'value' => $article->category?->value])</div>
        <div class="col-md-4">@include('backend-testing.partials.select', ['name' => 'status', 'label' => 'Status publikasi', 'options' => collect(\App\Enums\ArticleStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all(), 'value' => $article->status?->value])</div>
        <div class="col-md-4">@include('backend-testing.partials.field', ['name' => 'published_at', 'label' => 'Tanggal publikasi', 'type' => 'date', 'value' => $article->published_at?->format('Y-m-d')])</div>
    </div>
    @include('backend-testing.partials.select', ['name' => 'thumbnail_preset', 'label' => 'Ilustrasi bawaan (opsional)', 'placeholder' => 'Tanpa ilustrasi', 'options' => collect(\App\Enums\ThumbnailPreset::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all(), 'value' => $article->thumbnail_preset?->value])
    <div class="mb-3">
        <label class="form-label" for="thumbnail">Unggah thumbnail (JPG/PNG, maks 2 MB)</label>
        <input class="form-control" type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png">
        @if ($article->thumbnail_path)
            <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="remove_thumbnail" value="1" id="remove_thumbnail"><label class="form-check-label" for="remove_thumbnail">Hapus thumbnail saat ini</label></div>
        @endif
    </div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
