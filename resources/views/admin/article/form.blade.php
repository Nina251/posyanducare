@extends('layouts.panel')
@php
    $editing = $article->exists;
    $title = $editing ? 'Ubah artikel' : 'Tulis artikel baru';
    $crumbs = ['Artikel Edukasi' => route('admin.artikel.index'), $editing ? 'Ubah artikel' : 'Artikel baru' => null];
    $invalid = fn (string $field) => $errors->has($field) ? 'is-invalid' : '';
    $status = old('status', $article->status?->value ?? 'draft');
    $preset = old('thumbnail_preset', $article->thumbnail_preset?->value ?? ($article->thumbnail_path ? null : \App\Enums\ThumbnailPreset::KmsChart->value));
    $previewSrc = $article->thumbnail_path && ! old('thumbnail_preset')
        ? \App\Support\ImageStorage::url($article->thumbnail_path)
        : asset('images/thumbnails/'.($preset ?? 'grafik-kms').'.svg');
@endphp
@section('title', $title)

@section('content')
    <x-panel.title :title="$title" :lead="$editing ? 'Perubahan langsung tampil di situs publik bila artikel berstatus Published.' : 'Artikel baru disimpan sebagai draf sampai Anda menerbitkannya.'">
        <a href="{{ $editing ? route('admin.artikel.show', $article) : route('admin.artikel.index') }}" class="pc-link-arrow"><x-icon name="arrow-left" size="18" /> Kembali</a>
    </x-panel.title>

    <form method="POST" action="{{ $editing ? route('admin.artikel.update', $article) : route('admin.artikel.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        @if ($errors->any())
            <div class="pc-callout is-danger mb-4" role="alert"><x-icon name="circle-alert" size="20" /> <div>Artikel belum tersimpan. Periksa kembali isian yang ditandai.</div></div>
        @endif

        <div class="row g-4 align-items-start">
            <div class="col-xl-8">
                <section class="pc-card pc-card__body" aria-label="Isi artikel">
                    <x-panel.field name="title" label="Judul" required>
                        <input type="text" class="form-control pc-title-input {{ $invalid('title') }}" id="title" name="title" value="{{ old('title', $article->title) }}" placeholder="Judul yang menjawab pertanyaan orang tua" maxlength="200" required>
                    </x-panel.field>

                    <x-panel.field name="excerpt" label="Ringkasan" required>
                        <textarea class="form-control {{ $invalid('excerpt') }}" id="excerpt" name="excerpt" rows="3" maxlength="220" data-counter placeholder="Satu sampai dua kalimat yang tampil di kartu artikel" required>{{ old('excerpt', $article->excerpt) }}</textarea>
                        <div class="form-text"><span data-counter-for="excerpt">0/220</span> karakter</div>
                    </x-panel.field>

                    <x-panel.field name="content" label="Konten artikel" required for="content-editor">
                        <div class="pc-editor" data-editor>
                            <div data-editor-ui hidden>
                                <div class="pc-editor__bar" role="toolbar" aria-label="Format teks">
                                    <button type="button" data-cmd="h2" title="Subjudul" aria-label="Subjudul"><strong class="small">H2</strong></button>
                                    <button type="button" data-cmd="p" title="Paragraf" aria-label="Paragraf"><strong class="small">P</strong></button>
                                    <span class="sep" aria-hidden="true"></span>
                                    <button type="button" data-cmd="bold" title="Tebal" aria-label="Tebal"><x-icon name="bold" size="16" /></button>
                                    <button type="button" data-cmd="italic" title="Miring" aria-label="Miring"><x-icon name="italic" size="16" /></button>
                                    <span class="sep" aria-hidden="true"></span>
                                    <button type="button" data-cmd="insertUnorderedList" title="Daftar" aria-label="Daftar berpoin"><x-icon name="list" size="16" /></button>
                                    <button type="button" data-cmd="insertOrderedList" title="Daftar bernomor" aria-label="Daftar bernomor"><x-icon name="list-ordered" size="16" /></button>
                                    <button type="button" data-cmd="blockquote" title="Kutipan" aria-label="Kutipan"><x-icon name="quote" size="16" /></button>
                                    <button type="button" data-cmd="link" title="Tautan" aria-label="Sisipkan tautan"><x-icon name="link" size="16" /></button>
                                </div>
                                <div class="pc-editor__area" id="content-editor" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Konten artikel" data-editor-area data-placeholder="Mulai menulis. Gunakan subjudul agar mudah dipindai."></div>
                            </div>
                            {{-- Tanpa JavaScript, HTML terbatas dapat ditulis langsung; server selalu menyanitasi ulang. --}}
                            <textarea class="form-control border-0 {{ $invalid('content') }}" id="content" name="content" rows="14" required>{{ old('content', $article->content) }}</textarea>
                        </div>
                        <div class="form-text" data-editor-words>0 kata · sekitar 1 menit membaca</div>
                    </x-panel.field>

                    <x-panel.field name="sources" label="Sumber referensi" required help="Wajib untuk artikel kesehatan. Satu sumber per baris." class="mb-0">
                        <textarea class="form-control {{ $invalid('sources') }}" id="sources" name="sources" rows="4" placeholder="Satu sumber per baris, contoh: Kementerian Kesehatan RI. Buku KIA." required>{{ old('sources', $article->sources) }}</textarea>
                    </x-panel.field>
                </section>
            </div>

            <div class="col-xl-4">
                <section class="pc-card mb-3" aria-labelledby="publikasi">
                    <div class="pc-card__head">
                        <h2 id="publikasi">Publikasi</h2>
                        <x-stamp :status="$status === 'published' ? \App\Enums\ArticleStatus::Published : \App\Enums\ArticleStatus::Draft" />
                    </div>
                    <div class="pc-card__body">
                        <fieldset class="mb-3">
                            <legend class="form-label fs-6">Status publikasi</legend>
                            @foreach (\App\Enums\ArticleStatus::cases() as $case)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="status" id="status-{{ $case->value }}" value="{{ $case->value }}" @checked($status === $case->value)>
                                    <label class="form-check-label" for="status-{{ $case->value }}">{{ $case->label() }}</label>
                                </div>
                            @endforeach
                            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </fieldset>

                        <x-panel.field name="published_at" label="Tanggal publikasi" required help="Artikel Published tampil mulai tanggal ini.">
                            <input type="date" class="form-control {{ $invalid('published_at') }}" id="published_at" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}" required>
                        </x-panel.field>

                        <x-panel.field name="category" label="Kategori" required>
                            <select class="form-select {{ $invalid('category') }}" id="category" name="category" required>
                                <option value="">Pilih kategori</option>
                                @foreach (\App\Enums\ArticleCategory::cases() as $c)
                                    <option value="{{ $c->value }}" @selected(old('category', $article->category?->value) === $c->value)>{{ $c->label() }}</option>
                                @endforeach
                            </select>
                        </x-panel.field>

                        <fieldset class="mb-3">
                            <legend class="form-label fs-6">Thumbnail</legend>
                            <span class="pc-thumb mb-2"><img src="{{ $previewSrc }}" alt="Pratinjau thumbnail" data-thumb-preview></span>
                            <div class="pc-preset-chips mb-2">
                                @foreach (\App\Enums\ThumbnailPreset::cases() as $p)
                                    <label>
                                        <input type="radio" name="thumbnail_preset" value="{{ $p->value }}" data-thumb-src="{{ asset('images/thumbnails/'.$p->value.'.svg') }}" @checked($preset === $p->value)>
                                        <span class="pc-chip">{{ $p->label() }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('thumbnail_preset')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <label class="pc-upload" for="thumbnail">
                                <x-icon name="upload" size="20" />
                                <strong data-thumb-file-name>Atau unggah gambar (JPG/PNG)</strong>
                                <small>Maksimal 2 MB. Gambar unggahan menggantikan ilustrasi.</small>
                            </label>
                            <input type="file" class="visually-hidden" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png" data-thumb-file>
                            @error('thumbnail')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @if ($article->thumbnail_path)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_thumbnail" value="1" id="remove_thumbnail">
                                    <label class="form-check-label" for="remove_thumbnail">Hapus gambar unggahan, pakai ilustrasi</label>
                                </div>
                            @endif
                        </fieldset>

                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-outline-ink" data-set-status="draft">Simpan draf</button>
                            <button type="submit" class="btn btn-primary" data-set-status="published"><x-icon name="check" size="18" /> Terbitkan</button>
                        </div>
                    </div>
                </section>

                <div class="pc-callout is-yellow">
                    <x-icon name="info" size="18" />
                    <div>Halaman publik otomatis menampilkan disclaimer bahwa edukasi bukan pengganti konsultasi tenaga kesehatan.</div>
                </div>
            </div>
        </div>
    </form>
@endsection
