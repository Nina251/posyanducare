<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use App\Repositories\ArticleRepository;
use App\Support\ArticleContentSanitizer;
use App\Support\ImageStorage;
use App\Support\SlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ArticleService
{
    public function __construct(
        private readonly ArticleRepository $articles,
        private readonly ActivityLogService $activity,
        private readonly ArticleContentSanitizer $sanitizer,
        private readonly ImageStorage $images,
        private readonly SlugGenerator $slugs,
    ) {}

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->articles->paginateForAdmin($filters, config('posyanducare.per_page.admin'));
    }

    public function create(array $data, ?UploadedFile $thumbnail, User $actor): Article
    {
        return DB::transaction(function () use ($data, $thumbnail, $actor) {
            $attributes = $this->attributes($data);

            if ($thumbnail) {
                $attributes['thumbnail_path'] = $this->images->store($thumbnail, 'article-thumbnails');
            }

            $article = $this->articles->create($attributes, [
                'author_id' => $actor->id,
                'slug' => $this->slugs->unique($data['title'], fn (string $s) => $this->articles->slugExists($s), 200),
            ]);

            $verb = $article->isPublished() ? 'menerbitkan' : 'menyimpan draf';
            $this->activity->record($actor, $article->isPublished() ? 'published' : 'created', 'article', $article->id, "{$verb} artikel \"{$article->title}\"");

            return $article;
        });
    }

    public function update(Article $article, array $data, ?UploadedFile $thumbnail, bool $removeThumbnail, User $actor): Article
    {
        return DB::transaction(function () use ($article, $data, $thumbnail, $removeThumbnail, $actor) {
            $wasPublished = $article->isPublished();
            $attributes = $this->attributes($data);
            $ownership = [];

            if ($data['title'] !== $article->title) {
                $ownership['slug'] = $this->slugs->unique($data['title'], fn (string $s) => $this->articles->slugExists($s, $article->id), 200);
            }

            if ($thumbnail) {
                $attributes['thumbnail_path'] = $this->images->replace($article->thumbnail_path, $thumbnail, 'article-thumbnails');
            } elseif ($removeThumbnail) {
                $this->images->delete($article->thumbnail_path);
                $attributes['thumbnail_path'] = null;
            }

            $this->articles->update($article, $attributes, $ownership);

            [$action, $verb] = match (true) {
                ! $wasPublished && $article->isPublished() => ['published', 'menerbitkan'],
                $wasPublished && ! $article->isPublished() => ['unpublished', 'menarik kembali'],
                default => ['updated', 'memperbarui'],
            };
            $this->activity->record($actor, $action, 'article', $article->id, "{$verb} artikel \"{$article->title}\"");

            return $article;
        });
    }

    public function publish(Article $article, User $actor): Article
    {
        $this->articles->update($article, [
            'status' => ArticleStatus::Published,
            'published_at' => $article->published_at ?? today(),
        ]);
        $this->activity->record($actor, 'published', 'article', $article->id, "menerbitkan artikel \"{$article->title}\"");

        return $article;
    }

    /** BR-029: unpublish mengembalikan ke Draft. */
    public function unpublish(Article $article, User $actor): Article
    {
        $this->articles->update($article, ['status' => ArticleStatus::Draft]);
        $this->activity->record($actor, 'unpublished', 'article', $article->id, "menarik kembali artikel \"{$article->title}\"");

        return $article;
    }

    public function delete(Article $article, User $actor): void
    {
        DB::transaction(function () use ($article, $actor) {
            $thumbnail = $article->thumbnail_path;
            $this->articles->delete($article);
            $this->images->delete($thumbnail);
            $this->activity->record($actor, 'deleted', 'article', $article->id, "menghapus artikel \"{$article->title}\"");
        });
    }

    private function attributes(array $data): array
    {
        return [
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'content' => $this->sanitizer->sanitize($data['content']),
            'sources' => trim(preg_replace("/\R+/", "\n", $data['sources'])),
            'category' => $data['category'],
            'thumbnail_preset' => $data['thumbnail_preset'] ?? null,
            'status' => $data['status'],
            'published_at' => $data['published_at'],
        ];
    }
}
