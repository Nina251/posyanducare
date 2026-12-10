<?php

namespace Database\Seeders;

use App\Enums\PublicationStatus;
use App\Enums\ScheduleStatus;
use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Jadwal relatif terhadap tanggal seeding agar selalu ada data lampau & mendatang.
 */
class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', config('posyanducare.seed.admin_email'))->first();
        $posyandus = Posyandu::query()->with('kaders')->orderBy('id')->get();

        foreach ($posyandus as $index => $posyandu) {
            $creator = $posyandu->kaders->first() ?? $admin;
            $offset = $index % 6;

            $rows = [
                ['Posyandu Balita Bulan Lalu', -24 + $offset, '08:00', '11:00', ScheduleStatus::Completed, PublicationStatus::Published],
                ['Posyandu Balita Bulan Ini', 4 + $offset, '08:00', '11:00', ScheduleStatus::Upcoming, PublicationStatus::Published],
                ['Posyandu Balita Bulan Depan', 32 + $offset, '08:00', '11:00', ScheduleStatus::Upcoming, PublicationStatus::Published],
            ];

            if ($posyandu->name === 'Posyandu Melati 05') {
                $rows[] = ['Kelas MPASI', 18, '09:00', '11:00', ScheduleStatus::Upcoming, PublicationStatus::Draft];
            }

            if ($posyandu->name === 'Posyandu Mawar Dinoyo') {
                $rows[] = ['Penyuluhan Gizi Seimbang', 1, '08:00', '10:30', ScheduleStatus::Cancelled, PublicationStatus::Published];
                $rows[] = ['Pemeriksaan Ibu Hamil', 6, '07:30', '10:30', ScheduleStatus::Upcoming, PublicationStatus::Published];
            }

            foreach ($rows as [$title, $days, $start, $end, $status, $publication]) {
                $schedule = Schedule::query()->firstOrNew(['posyandu_id' => $posyandu->id, 'title' => $title]);
                $schedule->forceFill([
                    'posyandu_id' => $posyandu->id,
                    'date' => today()->addDays($days),
                    'start_time' => $start,
                    'end_time' => $end,
                    'location' => $posyandu->activity_location,
                    'description' => 'Penimbangan, pengukuran, dan pencatatan KMS. Bawa Buku KIA.',
                    'status' => $status,
                    'publication_status' => $publication,
                    'created_by' => $schedule->created_by ?? $creator?->id,
                ])->save();
            }
        }
    }
}
