<?php

namespace Database\Seeders;

use Illuminate\Support\Str;

/**
 * Utilitas bersama seeder.
 */
trait SeedsDemoCredentials
{
    /**
     * Ambil password demo dari konfigurasi (.env). Bila kosong, buat acak dan cetak
     * ke konsol agar tidak ada password tertulis di repository (NFR-SEC-011).
     */
    protected function demoPassword(?string $configured, string $label): string
    {
        if (filled($configured)) {
            return $configured;
        }

        $generated = Str::password(12, symbols: false);
        $this->command?->warn("Password {$label} tidak diset di .env. Password acak: {$generated}");

        return $generated;
    }
}
