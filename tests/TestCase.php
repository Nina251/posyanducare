<?php

namespace Tests;

use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Feature test tidak bergantung pada manifest hasil build Vite.
        $this->withoutVite();
    }

    protected function admin(array $attributes = []): User
    {
        return User::factory()->admin()->create($attributes);
    }

    protected function kader(?Posyandu $posyandu = null, array $attributes = []): User
    {
        return User::factory()->kader($posyandu ?? Posyandu::factory()->create())->create($attributes);
    }

    /** Data form Posyandu yang valid (wilayah sesuai config/regions.php). */
    protected function posyanduPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Posyandu Uji Coba',
            'description' => 'Posyandu untuk pengujian.',
            'province' => 'Jawa Timur',
            'city' => 'Kota Malang',
            'district' => 'Klojen',
            'village' => 'Kauman',
            'address' => 'Jl. Uji No. 1',
            'activity_location' => 'Balai RW 01',
            'contact_email' => 'uji@example.test',
            'is_active' => '1',
        ], $overrides);
    }

    protected function schedulePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Penimbangan Balita',
            'date' => today()->addDays(5)->format('Y-m-d'),
            'start_time' => '08:00',
            'end_time' => '11:00',
            'location' => 'Balai RW 02',
            'description' => 'Penimbangan rutin bulanan.',
            'status' => 'akan_datang',
            'publication_status' => 'published',
        ], $overrides);
    }

    protected function servicePayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Imunisasi Dasar',
            'category' => 'imunisasi',
            'description' => 'Imunisasi dasar lengkap untuk bayi.',
            'preparation' => 'Bawa buku KIA.',
            'is_active' => '1',
        ], $overrides);
    }

    protected function articlePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Membaca Grafik KMS',
            'excerpt' => 'Panduan singkat membaca grafik KMS.',
            'content' => '<h2>Pengantar</h2><p>Isi artikel.</p>',
            'sources' => "Kemenkes RI\nWHO",
            'category' => 'kms_tumbuh_kembang',
            'status' => 'draft',
            'published_at' => today()->format('Y-m-d'),
        ], $overrides);
    }
}
