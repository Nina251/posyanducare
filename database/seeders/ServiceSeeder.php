<?php

namespace Database\Seeders;

use App\Enums\ServiceCategory;
use App\Models\Posyandu;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /** Template layanan sesuai halaman Layanan Figma. */
    private const TEMPLATES = [
        'penimbangan' => ['Penimbangan Balita', ServiceCategory::WeighingMeasuring,
            'Berat badan anak ditimbang lalu dicatat di KMS untuk melihat garis pertumbuhannya.',
            'Bawa Buku KIA/KMS. Kenakan pakaian tipis pada anak agar hasil timbang akurat.'],
        'pengukuran' => ['Pengukuran Tinggi/Panjang Badan', ServiceCategory::WeighingMeasuring,
            'Panjang badan (di bawah 2 tahun) atau tinggi badan anak diukur untuk memantau pertumbuhan.',
            'Lepas sepatu, topi, dan ikat rambut anak sebelum diukur.'],
        'imunisasi' => ['Imunisasi Dasar & Lanjutan', ServiceCategory::Immunization,
            'Imunisasi sesuai jadwal nasional, diberikan oleh bidan atau petugas Puskesmas.',
            'Bawa Buku KIA. Pastikan anak tidak sedang demam tinggi; sampaikan kondisi anak ke petugas.'],
        'vitamin_a' => ['Pemberian Vitamin A', ServiceCategory::VitaminA,
            'Kapsul vitamin A untuk anak usia 6–59 bulan, umumnya pada bulan Februari dan Agustus.',
            'Bawa Buku KIA untuk pencatatan.'],
        'pmt' => ['PMT Penyuluhan', ServiceCategory::Pmt,
            'Pemberian makanan tambahan sekaligus contoh menu bergizi dari bahan lokal.',
            'Sampaikan ke kader bila anak memiliki alergi makanan.'],
        'kelas_gizi' => ['Kelas Gizi & MPASI', ServiceCategory::CounselingClass,
            'Penyuluhan gizi seimbang dan praktik membuat MPASI bersama kader.',
            'Tidak ada persiapan khusus. Boleh membawa catatan.'],
        'ibu_hamil' => ['Pemeriksaan Ibu Hamil', ServiceCategory::PregnantMother,
            'Penimbangan, pengukuran lingkar lengan, dan konsultasi singkat dengan bidan.',
            'Bawa Buku KIA dan kartu identitas.'],
    ];

    private const ASSIGNMENTS = [
        'Posyandu Melati 05' => ['penimbangan', 'pengukuran', 'imunisasi', 'pmt', 'kelas_gizi'],
        'Posyandu Mawar Dinoyo' => ['penimbangan', 'pengukuran', 'ibu_hamil'],
        'Posyandu Anggrek Kauman' => ['penimbangan', 'imunisasi'],
        'Posyandu Kenanga 12' => ['penimbangan', 'pengukuran', 'pmt', 'kelas_gizi'],
        'Posyandu Dahlia 03' => ['penimbangan', 'imunisasi', 'vitamin_a'],
        'Posyandu Seruni Samaan' => ['penimbangan'],
        'Posyandu Kemuning Beji' => ['penimbangan', 'vitamin_a'],
        'Posyandu Lavender Punten' => ['penimbangan', 'ibu_hamil'],
    ];

    public function run(): void
    {
        $posyandus = Posyandu::query()->pluck('id', 'name');

        foreach (self::ASSIGNMENTS as $posyanduName => $keys) {
            foreach ($keys as $key) {
                [$name, $category, $description, $preparation] = self::TEMPLATES[$key];
                $service = Service::query()->firstOrNew(['posyandu_id' => $posyandus[$posyanduName], 'name' => $name]);
                $service->forceFill([
                    'posyandu_id' => $posyandus[$posyanduName],
                    'category' => $category,
                    'description' => $description,
                    'preparation' => $preparation,
                    'is_active' => true,
                ])->save();
            }
        }
    }
}
