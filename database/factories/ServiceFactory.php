<?php

namespace Database\Factories;

use App\Enums\ServiceCategory;
use App\Models\Posyandu;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'posyandu_id' => Posyandu::factory(),
            'name' => 'Layanan '.fake()->unique()->words(2, true),
            'category' => fake()->randomElement(ServiceCategory::cases()),
            'description' => fake()->sentence(10),
            'preparation' => fake()->optional()->sentence(6),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
