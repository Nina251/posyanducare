<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Matriks hak akses (docs/01-system-analysis/access-control-matrix.md).
 */
class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_every_admin_page(): void
    {
        $admin = $this->admin();
        $posyandu = Posyandu::factory()->create();
        $kader = $this->kader($posyandu);
        $schedule = Schedule::factory()->for($posyandu)->create();
        $service = Service::factory()->for($posyandu)->create();
        $article = Article::factory()->for($admin, 'author')->create();

        $this->actingAs($admin);
        foreach ([
            '/admin', '/admin/posyandu', '/admin/posyandu/create', "/admin/posyandu/{$posyandu->id}", "/admin/posyandu/{$posyandu->id}/edit",
            '/admin/kader', '/admin/kader/create', "/admin/kader/{$kader->id}", "/admin/kader/{$kader->id}/edit",
            '/admin/jadwal', '/admin/jadwal/create', "/admin/jadwal/{$schedule->id}", "/admin/jadwal/{$schedule->id}/edit",
            '/admin/layanan', '/admin/layanan/create', "/admin/layanan/{$service->id}", "/admin/layanan/{$service->id}/edit",
            '/admin/artikel', '/admin/artikel/create', "/admin/artikel/{$article->id}", "/admin/artikel/{$article->id}/edit",
            '/akun',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_sees_schedules_of_all_posyandu(): void
    {
        $a = Schedule::factory()->create(['title' => 'Jadwal Alpha']);
        $b = Schedule::factory()->create(['title' => 'Jadwal Beta']);

        $this->actingAs($this->admin())->get('/admin/jadwal')
            ->assertSee('Jadwal Alpha')->assertSee('Jadwal Beta');
    }

    public function test_kader_cannot_open_admin_area(): void
    {
        $this->actingAs($this->kader());
        foreach (['/admin', '/admin/posyandu', '/admin/kader', '/admin/jadwal', '/admin/layanan', '/admin/artikel', '/admin/artikel/create'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_admin_cannot_open_kader_area(): void
    {
        $this->actingAs($this->admin())->get('/kader')->assertForbidden();
    }

    public function test_kader_cannot_manage_articles(): void
    {
        $admin = $this->admin();
        $article = Article::factory()->for($admin, 'author')->create();

        $this->actingAs($this->kader());
        $this->post('/admin/artikel', $this->articlePayload())->assertForbidden();
        $this->put("/admin/artikel/{$article->id}", $this->articlePayload())->assertForbidden();
        $this->patch("/admin/artikel/{$article->id}/terbitkan")->assertForbidden();
        $this->delete("/admin/artikel/{$article->id}")->assertForbidden();
        $this->assertDatabaseCount('articles', 1);
    }

    public function test_kader_cannot_manage_posyandu_or_kader_accounts(): void
    {
        $posyandu = Posyandu::factory()->create();
        $other = $this->kader($posyandu);

        $this->actingAs($this->kader());
        $this->post('/admin/posyandu', $this->posyanduPayload())->assertForbidden();
        $this->delete("/admin/posyandu/{$posyandu->id}")->assertForbidden();
        $this->post('/admin/kader', ['name' => 'X', 'email' => 'x@test.id', 'password' => 'abcd1234', 'posyandu_id' => $posyandu->id, 'is_active' => 1])->assertForbidden();
        $this->put("/admin/kader/{$other->id}", ['name' => 'Diretas'])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'x@test.id']);
        $this->assertNotSame('Diretas', $other->fresh()->name);
    }

    public function test_kader_has_no_delete_route_for_schedules_and_services(): void
    {
        $kader = $this->kader();
        $schedule = Schedule::factory()->for($kader->posyandu)->create();
        $service = Service::factory()->for($kader->posyandu)->create();

        $this->actingAs($kader);
        $this->delete("/kader/jadwal/{$schedule->id}")->assertStatus(405);
        $this->delete("/kader/layanan/{$service->id}")->assertStatus(405);
        $this->delete("/admin/jadwal/{$schedule->id}")->assertForbidden();
        $this->delete("/admin/layanan/{$service->id}")->assertForbidden();

        $this->assertModelExists($schedule);
        $this->assertModelExists($service);
    }

    public function test_kader_policy_denies_delete_even_for_own_posyandu(): void
    {
        $kader = $this->kader();
        $schedule = Schedule::factory()->for($kader->posyandu)->create();
        $service = Service::factory()->for($kader->posyandu)->create();

        $this->assertFalse($kader->can('delete', $schedule));
        $this->assertFalse($kader->can('delete', $service));
        $this->assertTrue($kader->can('update', $schedule));
    }

    public function test_admin_cannot_edit_another_admin_through_kader_routes(): void
    {
        $other = $this->admin();
        $this->actingAs($this->admin())->get("/admin/kader/{$other->id}/edit")->assertForbidden();
    }
}
