<?php

namespace Tests\Feature\Admin;

use App\Enums\ScheduleStatus;
use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleAndServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_schedule_for_any_posyandu(): void
    {
        $admin = $this->admin();
        $posyandu = Posyandu::factory()->create();

        $this->actingAs($admin)->post('/admin/jadwal', $this->schedulePayload(['posyandu_id' => $posyandu->id]))->assertRedirect();

        $schedule = Schedule::query()->firstOrFail();
        $this->assertSame($posyandu->id, $schedule->posyandu_id);
        $this->assertSame($admin->id, $schedule->created_by);
        $this->assertDatabaseHas('activity_logs', ['subject_type' => 'schedule', 'action' => 'created', 'posyandu_id' => $posyandu->id]);
    }

    public function test_schedule_time_and_enum_validation(): void
    {
        $posyandu = Posyandu::factory()->create();
        $this->actingAs($this->admin());

        $this->post('/admin/jadwal', $this->schedulePayload(['posyandu_id' => $posyandu->id, 'start_time' => '11:00', 'end_time' => '09:00']))
            ->assertSessionHasErrors(['end_time' => 'Jam selesai harus lebih besar dari jam mulai.']);
        $this->post('/admin/jadwal', $this->schedulePayload(['posyandu_id' => $posyandu->id, 'start_time' => '09:00', 'end_time' => '09:00']))
            ->assertSessionHasErrors('end_time');
        $this->post('/admin/jadwal', $this->schedulePayload(['posyandu_id' => $posyandu->id, 'status' => 'ngawur', 'publication_status' => 'x', 'date' => '31-12-2026']))
            ->assertSessionHasErrors(['status', 'publication_status', 'date']);
        $this->post('/admin/jadwal', $this->schedulePayload())->assertSessionHasErrors('posyandu_id');

        $this->assertDatabaseCount('schedules', 0);
    }

    public function test_status_change_is_logged(): void
    {
        $schedule = Schedule::factory()->create();

        $this->actingAs($this->admin())->put("/admin/jadwal/{$schedule->id}", $this->schedulePayload([
            'posyandu_id' => $schedule->posyandu_id, 'status' => 'selesai',
        ]))->assertSessionHasNoErrors();

        $this->assertSame(ScheduleStatus::Completed, $schedule->fresh()->status);
        $this->assertDatabaseHas('activity_logs', ['subject_id' => $schedule->id, 'action' => 'status_changed']);
    }

    public function test_schedule_filters(): void
    {
        $p = Posyandu::factory()->create();
        Schedule::factory()->for($p)->create(['title' => 'Kelas Ibu Hamil', 'date' => '2026-12-15']);
        Schedule::factory()->create(['title' => 'Imunisasi Campak', 'date' => '2027-01-10']);
        Schedule::factory()->draft()->create(['title' => 'Kegiatan Draf', 'date' => '2026-12-20']);

        $this->actingAs($this->admin());
        $this->get('/admin/jadwal?search=Ibu')->assertSee('Kelas Ibu Hamil')->assertDontSee('Imunisasi Campak');
        $this->get('/admin/jadwal?month=2027-01')->assertSee('Imunisasi Campak')->assertDontSee('Kelas Ibu Hamil');
        $this->get("/admin/jadwal?posyandu_id={$p->id}")->assertSee('Kelas Ibu Hamil')->assertDontSee('Imunisasi Campak');
        $this->get('/admin/jadwal?publication=draft')->assertSee('Kegiatan Draf')->assertDontSee('Kelas Ibu Hamil');
        $this->get('/admin/jadwal?month=bukan-bulan')->assertOk();
    }

    public function test_admin_deletes_schedule_and_service(): void
    {
        $schedule = Schedule::factory()->create();
        $service = Service::factory()->create();

        $this->actingAs($this->admin());
        $this->delete("/admin/jadwal/{$schedule->id}")->assertRedirect(route('admin.jadwal.index'));
        $this->delete("/admin/layanan/{$service->id}")->assertRedirect(route('admin.layanan.index'));
        $this->assertModelMissing($schedule);
        $this->assertModelMissing($service);
    }

    public function test_service_name_unique_per_posyandu_only(): void
    {
        $p1 = Posyandu::factory()->create();
        $p2 = Posyandu::factory()->create();
        Service::factory()->for($p1)->create(['name' => 'Imunisasi Dasar']);

        $this->actingAs($this->admin());
        $this->post('/admin/layanan', $this->servicePayload(['posyandu_id' => $p1->id]))->assertSessionHasErrors('name');
        $this->post('/admin/layanan', $this->servicePayload(['posyandu_id' => $p2->id]))->assertSessionHasNoErrors();
        $this->post('/admin/layanan', $this->servicePayload(['posyandu_id' => $p2->id, 'name' => 'Lain', 'category' => 'x']))->assertSessionHasErrors('category');

        $this->assertDatabaseCount('services', 2);
    }

    public function test_service_update_and_filters(): void
    {
        $service = Service::factory()->create(['name' => 'PMT Penyuluhan', 'category' => 'pmt']);
        Service::factory()->create(['name' => 'Vitamin A Februari', 'category' => 'vitamin_a']);

        $this->actingAs($this->admin());
        $this->put("/admin/layanan/{$service->id}", $this->servicePayload(['posyandu_id' => $service->posyandu_id, 'name' => 'PMT Lokal', 'category' => 'pmt', 'is_active' => '0']))
            ->assertSessionHasNoErrors();
        $this->assertFalse($service->fresh()->is_active);

        $this->get('/admin/layanan?category=vitamin_a')->assertSee('Vitamin A Februari')->assertDontSee('PMT Lokal');
        $this->get('/admin/layanan?search=PMT')->assertSee('PMT Lokal')->assertDontSee('Vitamin A Februari');
    }
}
