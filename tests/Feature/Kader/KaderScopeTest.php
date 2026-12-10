<?php

namespace Tests\Feature\Kader;

use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kader hanya mengelola data Posyandu sendiri (BR-006, BR-007).
 */
class KaderScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_kader_sees_only_own_posyandu_schedules_and_services(): void
    {
        $kader = $this->kader();
        Schedule::factory()->for($kader->posyandu)->create(['title' => 'Jadwal Milik Sendiri']);
        Schedule::factory()->create(['title' => 'Jadwal Posyandu Lain']);
        Service::factory()->for($kader->posyandu)->create(['name' => 'Layanan Sendiri']);
        Service::factory()->create(['name' => 'Layanan Lain']);

        $this->actingAs($kader);
        $this->get('/kader/jadwal')->assertOk()->assertSee('Jadwal Milik Sendiri')->assertDontSee('Jadwal Posyandu Lain');
        $this->get('/kader/layanan')->assertOk()->assertSee('Layanan Sendiri')->assertDontSee('Layanan Lain');
    }

    public function test_kader_posyandu_filter_in_query_string_is_ignored(): void
    {
        $kader = $this->kader();
        $other = Schedule::factory()->create(['title' => 'Jadwal Posyandu Lain']);

        $this->actingAs($kader)->get("/kader/jadwal?posyandu_id={$other->posyandu_id}")->assertDontSee('Jadwal Posyandu Lain');
    }

    public function test_kader_creates_schedule_for_own_posyandu_even_when_tampering_posyandu_id(): void
    {
        $kader = $this->kader();
        $other = Posyandu::factory()->create();

        $this->actingAs($kader)->post('/kader/jadwal', $this->schedulePayload(['posyandu_id' => $other->id]))->assertRedirect();

        $schedule = Schedule::query()->firstOrFail();
        $this->assertSame($kader->posyandu_id, $schedule->posyandu_id);
        $this->assertSame($kader->id, $schedule->created_by);
        $this->assertSame(0, Schedule::query()->where('posyandu_id', $other->id)->count());
    }

    public function test_kader_cannot_move_schedule_to_other_posyandu(): void
    {
        $kader = $this->kader();
        $other = Posyandu::factory()->create();
        $schedule = Schedule::factory()->for($kader->posyandu)->create();

        $this->actingAs($kader)->put("/kader/jadwal/{$schedule->id}", $this->schedulePayload(['posyandu_id' => $other->id, 'title' => 'Judul Baru']))
            ->assertSessionHasNoErrors();

        $schedule->refresh();
        $this->assertSame('Judul Baru', $schedule->title);
        $this->assertSame($kader->posyandu_id, $schedule->posyandu_id);
    }

    public function test_kader_cannot_view_or_edit_other_posyandu_data_idor(): void
    {
        $kader = $this->kader();
        $schedule = Schedule::factory()->create(['title' => 'Asli']);
        $service = Service::factory()->create(['name' => 'Asli']);

        $this->actingAs($kader);
        $this->get("/kader/jadwal/{$schedule->id}")->assertForbidden();
        $this->get("/kader/jadwal/{$schedule->id}/edit")->assertForbidden();
        $this->put("/kader/jadwal/{$schedule->id}", $this->schedulePayload(['title' => 'Diretas']))->assertForbidden();
        $this->get("/kader/layanan/{$service->id}")->assertForbidden();
        $this->put("/kader/layanan/{$service->id}", $this->servicePayload(['name' => 'Diretas']))->assertForbidden();

        $this->assertSame('Asli', $schedule->fresh()->title);
        $this->assertSame('Asli', $service->fresh()->name);
    }

    public function test_kader_creates_and_updates_service_for_own_posyandu(): void
    {
        $kader = $this->kader();
        $other = Posyandu::factory()->create();

        $this->actingAs($kader)->post('/kader/layanan', $this->servicePayload(['posyandu_id' => $other->id]))->assertRedirect();
        $service = Service::query()->firstOrFail();
        $this->assertSame($kader->posyandu_id, $service->posyandu_id);

        $this->post('/kader/layanan', $this->servicePayload())->assertSessionHasErrors('name');

        $this->put("/kader/layanan/{$service->id}", $this->servicePayload(['name' => 'Imunisasi Lanjutan', 'is_active' => '0']))->assertSessionHasNoErrors();
        $this->assertSame('Imunisasi Lanjutan', $service->fresh()->name);
    }

    public function test_kader_dashboard_shows_only_own_numbers(): void
    {
        $kader = $this->kader();
        Schedule::factory()->count(2)->for($kader->posyandu)->create();
        Schedule::factory()->past()->for($kader->posyandu)->create();
        Schedule::factory()->count(4)->create();
        Service::factory()->count(3)->for($kader->posyandu)->create();
        Service::factory()->count(5)->create();

        $this->actingAs($kader)->get('/kader')->assertOk()
            ->assertViewHas('posyandu', fn ($p) => $p->id === $kader->posyandu_id)
            ->assertViewHas('schedule', fn ($s) => $s['total'] === 3 && $s['upcoming'] === 2)
            ->assertViewHas('service', fn ($s) => $s['total'] === 3)
            ->assertViewHas('upcoming', fn ($u) => $u->every(fn ($s) => $s->posyandu_id === $kader->posyandu_id));
    }
}
