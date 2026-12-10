<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Data demonstrasi PosyanduCare. Idempoten: aman dijalankan ulang (updateOrCreate).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PosyanduSeeder::class,
            KaderSeeder::class,
            ServiceSeeder::class,
            ScheduleSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
