<?php

namespace App\Http\Requests\Admin;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Enums\ThumbnailPreset;
use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Tulis Artikel (FR-ADM-021..024, BR-027).
 */
class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $article = $this->route('article');

        return $article instanceof Article
            ? $this->user()->can('update', $article)
            : $this->user()->can('create', Article::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['required', 'string', 'max:220'],
            'content' => ['required', 'string', 'max:100000'],
            'sources' => ['required', 'string', 'max:5000'],
            'category' => ['required', Rule::enum(ArticleCategory::class)],
            'thumbnail_preset' => ['nullable', Rule::enum(ThumbnailPreset::class)],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:'.config('posyanducare.upload_max_kb.article_thumbnail')],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'status' => ['required', Rule::enum(ArticleStatus::class)],
            'published_at' => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function articleData(): array
    {
        return collect($this->validated())->except(['thumbnail', 'remove_thumbnail'])->all();
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'excerpt' => 'ringkasan',
            'content' => 'konten artikel',
            'sources' => 'sumber referensi',
            'category' => 'kategori',
            'thumbnail' => 'thumbnail',
            'status' => 'status publikasi',
            'published_at' => 'tanggal publikasi',
        ];
    }
}
