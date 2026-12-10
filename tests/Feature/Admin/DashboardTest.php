<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Posyandu;
use App\Models\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_numbers_come_from_database(): void
    {
        $admin = $this->admin();
        $active = Posyandu::factory()->count(3)->create(['city' => 'Kota Malang', 'district' => 'Klojen', 'village' => 'Kauman']);
        Posyandu::factory()->inactive()->create();
        $this->kader($active[0]);
        $this->kader($active[1], ['is_active' => false]);
        Schedule::factory()->count(2)->for($active[0])->create();
        Schedule::factory()->past()->for($active[1])->create();
        Article::factory()->count(2)->for($admin, 'author')->create();
        Article::factory()->draft()->for($admin, 'author')->create();

        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertViewHas('posyandu', ['total' => 4, 'active' => 3, 'inactive' => 1])
            ->assertViewHas('kader', fn ($k) => $k['total'] === 2 && $k['active'] === 1)
            ->assertViewHas('schedule', fn ($s) => $s['total'] === 3 && $s['upcoming'] === 2)
            ->assertViewHas('article', ['total' => 3, 'published' => 2, 'draft' => 1])
            ->assertViewHas('per_district', fn ($d) => $d['Kota Malang']->firstWhere('district', 'Klojen')->total === 3);
    }

    public function test_empty_database_shows_zeroes_not_fake_numbers(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()
            ->assertViewHas('posyandu', ['total' => 0, 'active' => 0, 'inactive' => 0])
            ->assertViewHas('article', ['total' => 0, 'published' => 0, 'draft' => 0])
            ->assertSee('Belum ada Posyandu aktif.');
    }
}
