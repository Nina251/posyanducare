<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Default: Admin. Gunakan ->kader() untuk akun Kader.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password123'),
            'role' => UserRole::Admin,
            'posyandu_id' => null,
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => UserRole::Admin, 'posyandu_id' => null]);
    }

    public function kader(?Posyandu $posyandu = null): static
    {
        return $this->state(fn () => [
            'role' => UserRole::Kader,
            'posyandu_id' => $posyandu?->id ?? Posyandu::factory(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
