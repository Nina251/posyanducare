<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    use SeedsDemoCredentials;

    public function run(): void
    {
        $email = config('posyanducare.seed.admin_email');
        $admin = User::query()->firstOrNew(['email' => $email]);

        $attributes = [
            'name' => config('posyanducare.seed.admin_name'),
            'role' => UserRole::Admin,
            'posyandu_id' => null,
            'is_active' => true,
        ];

        if (! $admin->exists) {
            $attributes['password'] = $this->demoPassword(config('posyanducare.seed.admin_password'), "admin ({$email})");
        }

        $admin->forceFill($attributes)->save();
    }
}
