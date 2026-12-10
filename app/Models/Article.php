<?php

namespace App\Models;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Enums\ThumbnailPreset;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property ArticleStatus $status
 * @property ArticleCategory $category
 * @property Carbon|null $published_at
 */
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    /** @var list<string> author_id & slug ditetapkan ArticleService. */
    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'sources',
        'category',
        'thumbnail_preset',
        'thumbnail_path',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'category' => ArticleCategory::class,
            'status' => ArticleStatus::class,
            'thumbnail_preset' => ThumbnailPreset::class,
            'published_at' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** Artikel yang tampil publik (BR-015, BR-028). */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ArticleStatus::Published->value)
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', today());
    }

    public function isPublished(): bool
    {
        return $this->status === ArticleStatus::Published;
    }

    /** @return list<string> */
    public function sourceList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->sources) ?: [])));
    }

    public function wordCount(): int
    {
        return str_word_count(strip_tags((string) $this->content));
    }

    /** Perkiraan menit membaca (200 kata/menit, minimal 1). */
    public function readingMinutes(): int
    {
        return max(1, (int) ceil($this->wordCount() / 200));
    }

    public function plainExcerpt(int $limit = 160): string
    {
        return Str::limit((string) $this->excerpt, $limit);
    }
}
