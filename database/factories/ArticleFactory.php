<?php

namespace Database\Factories;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Enums\ThumbnailPreset;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(6), '.');

        return [
            'author_id' => User::factory()->admin(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->sentence(15),
            'content' => '<p>'.fake()->paragraph().'</p>',
            'sources' => "Kementerian Kesehatan RI. Buku KIA.\nWHO. Child Growth Standards.",
            'category' => fake()->randomElement(ArticleCategory::cases()),
            'thumbnail_preset' => fake()->randomElement(ThumbnailPreset::cases()),
            'status' => ArticleStatus::Published,
            'published_at' => today()->subDays(fake()->numberBetween(1, 60)),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => ArticleStatus::Draft]);
    }
}
