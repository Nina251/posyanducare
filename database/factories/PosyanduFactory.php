<?php

namespace Database\Factories;

use App\Models\Posyandu;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * @extends Factory<Posyandu>
 */
class PosyanduFactory extends Factory
{
    public function definition(): array
    {
        $province = 'Jawa Timur';
        $city = Arr::random(array_keys(config("regions.$province")));
        $district = Arr::random(array_keys(config("regions.$province.$city")));
        $village = Arr::random(config("regions.$province.$city.$district"));
        $name = 'Posyandu '.ucfirst(fake()->unique()->word()).' '.fake()->unique()->numberBetween(1, 9999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(12),
            'province' => $province,
            'city' => $city,
            'district' => $district,
            'village' => $village,
            'address' => 'Jl. '.fake()->streetName().', '.$village,
            'activity_location' => 'Balai RW '.fake()->numberBetween(1, 12).' '.$village,
            'contact_email' => fake()->optional()->safeEmail(),
            'additional_info' => null,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
