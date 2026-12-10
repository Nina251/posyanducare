<?php

namespace App\Repositories;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ArticleRepository
{
    /**
     * @param  array{search?: string|null, category?: string|null, status?: string|null}  $filters
     */
    public function paginateForAdmin(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->filtered($filters)
            ->with('author:id,name')
            ->when(in_array($filters['status'] ?? null, ArticleStatus::values(), true), fn (Builder $q) => $q->where('status', $filters['status']))
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginatePublished(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->filtered($filters)
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function featured(): ?Article
    {
        return Article::query()->published()->orderByDesc('published_at')->orderByDesc('id')->first();
    }

    public function latestPublished(int $limit): Collection
    {
        return Article::query()->published()->orderByDesc('published_at')->orderByDesc('id')->limit($limit)->get();
    }

    public function findPublishedBySlug(string $slug): ?Article
    {
        return Article::query()->published()->where('slug', $slug)->first();
    }

    public function related(Article $article, int $limit): Collection
    {
        return Article::query()
            ->published()
            ->where('category', $article->category->value)
            ->whereKeyNot($article->getKey())
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return Article::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q, int $id) => $q->whereKeyNot($id))
            ->exists();
    }

    public function create(array $attributes, array $ownership): Article
    {
        $article = new Article($attributes);
        $article->forceFill($ownership)->save();

        return $article;
    }

    public function update(Article $article, array $attributes, array $ownership = []): Article
    {
        $article->fill($attributes)->forceFill($ownership)->save();

        return $article;
    }

    public function delete(Article $article): void
    {
        $article->delete();
    }

    /** @return array{total: int, published: int, draft: int} */
    public function stats(): array
    {
        $published = Article::query()->where('status', ArticleStatus::Published->value)->count();
        $total = Article::query()->count();

        return ['total' => $total, 'published' => $published, 'draft' => $total - $published];
    }

    private function filtered(array $filters): Builder
    {
        return Article::query()
            ->when($filters['search'] ?? null, function (Builder $q, string $s) {
                $like = '%'.addcslashes($s, '\\%_').'%';
                $q->where(fn (Builder $q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like));
            })
            ->when(in_array($filters['category'] ?? null, ArticleCategory::values(), true), fn (Builder $q) => $q->where('category', $filters['category']));
    }
}
