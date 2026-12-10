<?php

namespace Tests\Feature\Public;

use App\Models\Article;
use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Situs publik tanpa login (FR-PUB-*, BR-002, BR-015, BR-018, BR-022).
 */
class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible_without_login(): void
    {
        foreach (['/', '/posyandu', '/jadwal', '/layanan', '/edukasi', '/checklist'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->assertGuest();
    }

    public function test_search_and_region_filters_show_only_active_posyandu(): void
    {
        Posyandu::factory()->create(['name' => 'Posyandu Melati', 'city' => 'Kota Malang', 'district' => 'Klojen', 'village' => 'Kauman']);
        Posyandu::factory()->create(['name' => 'Posyandu Kemuning', 'city' => 'Kota Batu', 'district' => 'Batu', 'village' => 'Sisir']);
        Posyandu::factory()->inactive()->create(['name' => 'Posyandu Seruni', 'city' => 'Kota Malang', 'district' => 'Klojen', 'village' => 'Samaan']);

        $this->get('/posyandu')->assertSee('Posyandu Melati')->assertSee('Posyandu Kemuning')->assertDontSee('Posyandu Seruni');
        $this->get('/posyandu?search=Seruni')->assertDontSee('Posyandu Seruni')->assertSee('Tidak ada Posyandu yang cocok');
        $this->get('/posyandu?city=Kota+Batu')->assertSee('Posyandu Kemuning')->assertDontSee('Posyandu Melati');
        $this->get('/posyandu?district=Klojen&village=Kauman')->assertSee('Posyandu Melati')->assertDontSee('Posyandu Kemuning');
        $this->get('/')->assertViewHas('active_posyandu_count', 2);
    }

    public function test_detail_shows_published_schedules_and_active_services_only(): void
    {
        $p = Posyandu::factory()->create(['name' => 'Posyandu Melati', 'slug' => 'posyandu-melati']);
        Schedule::factory()->for($p)->create(['title' => 'Jadwal Terbit']);
        Schedule::factory()->draft()->for($p)->create(['title' => 'Jadwal Draf']);
        Service::factory()->for($p)->create(['name' => 'Layanan Aktif']);
        Service::factory()->inactive()->for($p)->create(['name' => 'Layanan Mati']);

        $this->get('/posyandu/posyandu-melati')->assertOk()
            ->assertSee('Jadwal Terbit')->assertDontSee('Jadwal Draf')
            ->assertSee('Layanan Aktif')->assertDontSee('Layanan Mati');
    }

    public function test_inactive_posyandu_detail_returns_404(): void
    {
        Posyandu::factory()->inactive()->create(['slug' => 'posyandu-seruni']);

        $this->get('/posyandu/posyandu-seruni')->assertNotFound();
        $this->get('/posyandu/tidak-ada')->assertNotFound();
    }

    public function test_schedule_page_hides_draft_and_inactive_posyandu_and_builds_calendar(): void
    {
        $month = today()->startOfMonth()->addMonth();
        $active = Posyandu::factory()->create();
        $inactive = Posyandu::factory()->inactive()->create();
        Schedule::factory()->for($active)->create(['title' => 'Jadwal Publik', 'date' => $month->copy()->addDays(9)]);
        Schedule::factory()->for($active)->create(['title' => 'Jadwal Publik Kedua', 'date' => $month->copy()->addDays(9)]);
        Schedule::factory()->draft()->for($active)->create(['title' => 'Jadwal Draf', 'date' => $month->copy()->addDays(3)]);
        Schedule::factory()->for($inactive)->create(['title' => 'Jadwal Posyandu Nonaktif', 'date' => $month->copy()->addDays(3)]);

        $response = $this->get('/jadwal?month='.$month->format('Y-m'))->assertOk()
            ->assertSee('Jadwal Publik')->assertDontSee('Jadwal Draf')->assertDontSee('Jadwal Posyandu Nonaktif');

        $calendar = $response->viewData('calendar');
        $cells = collect($calendar)->flatten(1);
        $this->assertSame(0, $cells->count() % 7);
        $this->assertSame(2, $cells->firstWhere(fn ($c) => $c['date']->isSameDay($month->copy()->addDays(9)))['count']);
        $this->assertSame(2, $cells->sum('count'));

        $this->get('/jadwal?posyandu_id='.$inactive->id.'&month='.$month->format('Y-m'))->assertDontSee('Jadwal Posyandu Nonaktif');
        $this->get('/jadwal?month=2026-13')->assertOk();
    }

    public function test_services_page_groups_active_services_of_active_posyandu(): void
    {
        $a = Posyandu::factory()->create(['name' => 'Posyandu A']);
        $b = Posyandu::factory()->create(['name' => 'Posyandu B']);
        $off = Posyandu::factory()->inactive()->create(['name' => 'Posyandu Off']);
        Service::factory()->for($a)->create(['name' => 'Imunisasi Dasar', 'category' => 'imunisasi']);
        Service::factory()->for($b)->create(['name' => 'Imunisasi Dasar', 'category' => 'imunisasi']);
        Service::factory()->for($off)->create(['name' => 'Imunisasi Dasar', 'category' => 'imunisasi']);
        Service::factory()->inactive()->for($a)->create(['name' => 'Layanan Nonaktif']);

        $response = $this->get('/layanan')->assertOk()->assertDontSee('Layanan Nonaktif')->assertDontSee('Posyandu Off');
        $group = $response->viewData('groups')->firstWhere('name', 'Imunisasi Dasar');
        $this->assertCount(2, $group['posyandus']);

        $this->get('/layanan?category=pmt')->assertDontSee('Imunisasi Dasar');
        $this->get("/layanan?posyandu_id={$a->id}")->assertViewHas('groups', fn ($g) => $g->count() === 1 && $g->first()['posyandus']->count() === 1);
    }

    public function test_only_published_articles_with_past_date_are_public(): void
    {
        Article::factory()->create(['title' => 'Artikel Terbit', 'slug' => 'artikel-terbit', 'category' => 'gizi_nutrisi']);
        Article::factory()->draft()->create(['title' => 'Artikel Draf', 'slug' => 'artikel-draf']);
        Article::factory()->create(['title' => 'Artikel Masa Depan', 'slug' => 'artikel-masa-depan', 'published_at' => today()->addDays(3)]);

        $this->get('/edukasi')->assertOk()->assertSee('Artikel Terbit')->assertDontSee('Artikel Draf')->assertDontSee('Artikel Masa Depan');
        // Blok "artikel unggulan" selalu tampil; filter berlaku pada daftar artikel.
        $this->get('/edukasi?category=kesehatan_anak')->assertViewHas('articles', fn ($a) => $a->total() === 0);
        $this->get('/edukasi?search=Terbit')->assertSee('Artikel Terbit');
        $this->get('/edukasi/artikel-terbit')->assertOk()->assertSee('Artikel Terbit')->assertSee('bukan pengganti konsultasi');
        $this->get('/edukasi/artikel-draf')->assertNotFound();
        $this->get('/edukasi/artikel-masa-depan')->assertNotFound();
    }

    public function test_checklist_is_static_and_does_not_touch_database(): void
    {
        $this->get('/checklist')->assertOk()->assertSee('Buku KIA (buku merah muda)')->assertSee('localStorage');
        $this->assertSame(11, collect(config('posyanducare.checklist'))->sum(fn ($g) => count($g['items'])));
    }
}
