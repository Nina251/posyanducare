<?php

namespace Tests\Feature\Database;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrations_create_all_tables_and_columns(): void
    {
        foreach (['posyandus', 'users', 'schedules', 'services', 'articles', 'activity_logs', 'sessions', 'cache'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ada");
        }
        $this->assertTrue(Schema::hasColumns('users', ['role', 'posyandu_id', 'is_active', 'avatar_path', 'last_login_at']));
        $this->assertTrue(Schema::hasColumns('schedules', ['posyandu_id', 'status', 'publication_status', 'created_by', 'updated_by']));
        $this->assertTrue(Schema::hasColumns('articles', ['author_id', 'slug', 'status', 'published_at', 'sources']));
    }

    public function test_seeder_creates_consistent_demo_data_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $counts = fn () => [Posyandu::count(), User::count(), Schedule::count(), Service::count(), Article::count()];
        $first = $counts();

        $this->assertSame(1, User::query()->where('role', UserRole::Admin)->count());
        $this->assertGreaterThan(0, $first[2]);
        $this->assertGreaterThan(0, Posyandu::query()->where('is_active', false)->count());

        $this->seed(DatabaseSeeder::class);
        $this->assertSame($first, $counts());
    }

    public function test_no_orphans_after_seeding(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, User::query()->where('role', 'kader')->whereNull('posyandu_id')->count());
        $this->assertSame(0, User::query()->where('role', 'admin')->whereNotNull('posyandu_id')->count());
        $this->assertSame(0, Schedule::query()->whereDoesntHave('posyandu')->count());
        $this->assertSame(0, Service::query()->whereDoesntHave('posyandu')->count());
        $this->assertSame(0, Article::query()->whereDoesntHave('author')->count());
        $this->assertSame(0, Schedule::query()->whereColumn('end_time', '<=', 'start_time')->count());
    }

    public function test_relationships(): void
    {
        $p = Posyandu::factory()->create();
        $kader = $this->kader($p);
        $schedule = Schedule::factory()->for($p)->create();
        $service = Service::factory()->for($p)->create();
        $admin = $this->admin();
        $article = Article::factory()->for($admin, 'author')->create();

        $this->assertTrue($p->kaders->contains($kader));
        $this->assertTrue($p->schedules->contains($schedule));
        $this->assertTrue($p->services->contains($service));
        $this->assertTrue($kader->posyandu->is($p));
        $this->assertTrue($schedule->posyandu->is($p));
        $this->assertTrue($article->author->is($admin));
        $this->assertTrue($admin->articles->contains($article));
        $this->assertFalse($p->kaders->contains($admin));
    }

    public function test_foreign_keys_reject_missing_parent(): void
    {
        $this->expectException(QueryException::class);
        DB::table('schedules')->insert([
            'posyandu_id' => 999999, 'title' => 'X', 'date' => '2026-12-12', 'start_time' => '08:00', 'end_time' => '09:00',
            'location' => 'X', 'description' => 'X', 'status' => 'akan_datang', 'publication_status' => 'published',
        ]);
    }

    public function test_foreign_key_restricts_deleting_posyandu_with_children(): void
    {
        $schedule = Schedule::factory()->create();

        try {
            DB::table('posyandus')->where('id', $schedule->posyandu_id)->delete();
            $this->fail('Penghapusan Posyandu dengan jadwal seharusnya ditolak FK.');
        } catch (QueryException) {
            $this->assertModelExists($schedule->posyandu);
        }
    }

    public function test_deleting_user_nulls_activity_log_but_keeps_snapshot(): void
    {
        $kader = $this->kader();
        $log = ActivityLog::query()->create([
            'user_id' => $kader->id, 'actor_name' => $kader->name, 'actor_role' => 'kader',
            'posyandu_id' => $kader->posyandu_id, 'action' => 'created', 'subject_type' => 'schedule', 'subject_id' => 1, 'description' => 'uji',
        ]);

        $kader->delete();

        $log->refresh();
        $this->assertNull($log->user_id);
        $this->assertSame($kader->name, $log->actor_name);
    }
}
