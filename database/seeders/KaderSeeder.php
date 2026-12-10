<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Database\Seeder;

class KaderSeeder extends Seeder
{
    use SeedsDemoCredentials;

    /** [nama, email, posyandu, aktif] */
    public const DATA = [
        ['Sri Wahyuni', 'kader@posyanducare.example', 'Posyandu Melati 05', true],
        ['Endang Lestari', 'endang.l@posyanducare.example', 'Posyandu Melati 05', true],
        ['Nur Aini', 'nur.aini@posyanducare.example', 'Posyandu Mawar Dinoyo', true],
        ['Rina Kartikasari', 'rina.k@posyanducare.example', 'Posyandu Anggrek Kauman', true],
        ['Siti Maesaroh', 'siti.m@posyanducare.example', 'Posyandu Kenanga 12', true],
        ['Yuliana Dewi', 'yuliana.d@posyanducare.example', 'Posyandu Dahlia 03', false],
        ['Dwi Rahmawati', 'dwi.r@posyanducare.example', 'Posyandu Kemuning Beji', true],
        ['Wahyu Ningsih', 'wahyu.n@posyanducare.example', 'Posyandu Lavender Punten', true],
    ];

    public function run(): void
    {
        $password = null;
        $posyandus = Posyandu::query()->pluck('id', 'name');

        foreach (self::DATA as [$name, $email, $posyanduName, $active]) {
            $kader = User::query()->firstOrNew(['email' => $email]);
            $attributes = [
                'name' => $name,
                'role' => UserRole::Kader,
                'posyandu_id' => $posyandus[$posyanduName],
                'is_active' => $active,
            ];

            if (! $kader->exists) {
                $password ??= $this->demoPassword(config('posyanducare.seed.kader_password'), 'seluruh kader demo');
                $attributes['password'] = $password;
            }

            $kader->forceFill($attributes)->save();
        }
    }
}
