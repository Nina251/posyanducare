<?php

namespace Database\Factories;

use App\Enums\PublicationStatus;
use App\Enums\ScheduleStatus;
use App\Models\Posyandu;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'posyandu_id' => Posyandu::factory(),
            'title' => 'Posyandu Balita '.fake()->monthName(),
            'date' => today()->addDays(fake()->numberBetween(1, 30)),
            'start_time' => '08:00',
            'end_time' => '11:00',
            'location' => 'Balai RW '.fake()->numberBetween(1, 12),
            'description' => fake()->sentence(10),
            'status' => ScheduleStatus::Upcoming,
            'publication_status' => PublicationStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['publication_status' => PublicationStatus::Draft]);
    }

    public function past(): static
    {
        return $this->state(fn () => ['date' => today()->subDays(fake()->numberBetween(1, 30)), 'status' => ScheduleStatus::Completed]);
    }
}
