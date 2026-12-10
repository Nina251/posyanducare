<?php

namespace Database\Seeders;

use App\Models\Posyandu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PosyanduSeeder extends Seeder
{
    /** Data demonstrasi mengikuti desain Figma (nama, alamat, wilayah). */
    public const DATA = [
        ['Posyandu Melati 05', 'Kota Malang', 'Lowokwaru', 'Merjosari', 'Jl. Mertojoyo Selatan, Merjosari', 'Balai RW 05 Merjosari', 'melati05@posyanducare.example', true, -7.9393, 112.6015,
            'Posyandu balita yang melayani warga RW 05 dan sekitarnya. Kegiatan rutin dilakukan setiap bulan di balai RW dengan alur lima meja.',
            'Tersedia area tunggu teduh dan tempat menyusui. Bawa kain gendong untuk penimbangan dacin.'],
        ['Posyandu Mawar Dinoyo', 'Kota Malang', 'Lowokwaru', 'Dinoyo', 'Jl. MT Haryono gang IV, Dinoyo', 'Pos Kesehatan RW 02 Dinoyo', 'mawar.dinoyo@posyanducare.example', true, -7.9405, 112.6110,
            'Melayani balita dan ibu hamil warga RW 02 Dinoyo. Kegiatan setiap Sabtu pekan kedua.', null],
        ['Posyandu Anggrek Kauman', 'Kota Malang', 'Klojen', 'Kauman', 'Jl. Kauman, Kauman', 'Aula Kelurahan Kauman', null, true, -7.9826, 112.6265,
            'Posyandu balita di pusat kota untuk warga Kelurahan Kauman.', null],
        ['Posyandu Kenanga 12', 'Kota Malang', 'Lowokwaru', 'Tlogomas', 'Jl. Tlogo Indah, Tlogomas', 'Musala Al-Ikhlas, ruang serbaguna', null, true, -7.9258, 112.5994,
            'Posyandu balita RW 12 Tlogomas dengan kelas gizi bulanan.', null],
        ['Posyandu Dahlia 03', 'Kota Malang', 'Klojen', 'Oro-oro Dowo', 'Jl. Pahlawan Trip, Oro-oro Dowo', 'Balai RW 03 Oro-oro Dowo', null, true, -7.9671, 112.6202,
            'Melayani balita RW 03 Oro-oro Dowo, termasuk imunisasi lanjutan bersama Puskesmas.', null],
        ['Posyandu Seruni Samaan', 'Kota Malang', 'Klojen', 'Samaan', 'Jl. Kalpataru, Samaan', 'Balai RW 07 Samaan', null, false, null, null,
            'Posyandu sedang tidak beroperasi sementara.', null],
        ['Posyandu Kemuning Beji', 'Kota Batu', 'Junrejo', 'Beji', 'Jl. Raya Beji, Beji', 'Rumah Kader RT 03, Beji', null, true, -7.8890, 112.5530,
            'Posyandu balita Desa Beji yang dilaksanakan di rumah kader.', null],
        ['Posyandu Lavender Punten', 'Kota Batu', 'Bumiaji', 'Punten', 'Jl. Raya Punten, Punten', 'Balai Desa Punten', null, true, -7.8519, 112.5527,
            'Melayani balita dan ibu hamil Desa Punten.', null],
    ];

    public function run(): void
    {
        foreach (self::DATA as [$name, $city, $district, $village, $address, $location, $email, $active, $lat, $lng, $description, $info]) {
            Posyandu::query()->updateOrCreate(['name' => $name], [
                'slug' => Str::slug($name),
                'description' => $description,
                'province' => 'Jawa Timur',
                'city' => $city,
                'district' => $district,
                'village' => $village,
                'address' => $address,
                'activity_location' => $location,
                'contact_email' => $email,
                'additional_info' => $info,
                'latitude' => $lat,
                'longitude' => $lng,
                'is_active' => $active,
            ]);
        }
    }
}
