<?php

namespace Tests\Feature\Security;

use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_sql_injection_in_filters_is_treated_as_plain_text(): void
    {
        Posyandu::factory()->count(3)->create();
        $payloads = ["' OR '1'='1", "%' OR 1=1 --", "'; DROP TABLE posyandus; --", '%', '_'];

        foreach ($payloads as $p) {
            $this->get('/posyandu?search='.urlencode($p))->assertOk()->assertViewHas('posyandus', fn ($r) => $r->total() === 0);
            $this->get('/edukasi?search='.urlencode($p))->assertOk();
            $this->get('/jadwal?search='.urlencode($p).'&posyandu_id='.urlencode($p))->assertOk();
        }

        $this->assertSame(3, Posyandu::count());
    }

    public function test_array_query_parameters_do_not_crash(): void
    {
        $this->get('/posyandu?search[]=a&city[]=b')->assertOk();
        $this->actingAs($this->admin())->get('/admin/jadwal?search[]=a&month[]=2026-01')->assertOk();
    }

    public function test_stored_xss_is_escaped_in_output(): void
    {
        $xss = '<script>alert("xss")</script>';
        $p = Posyandu::factory()->create(['name' => 'Posyandu '.$xss, 'slug' => 'posyandu-xss', 'description' => $xss]);

        $this->get('/posyandu/posyandu-xss')->assertOk()
            ->assertDontSee($xss, false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);

        $this->get('/posyandu?search='.urlencode($xss))->assertDontSee($xss, false);
    }

    public function test_csrf_middleware_rejects_post_without_token(): void
    {
        $middleware = new class(app(), app('encrypter')) extends ValidateCsrfToken
        {
            protected function runningUnitTests()
            {
                return false;
            }
        };

        $request = Request::create('/login', 'POST', ['email' => 'a@b.c', 'password' => 'x']);
        $request->setLaravelSession(app('session.store'));

        $this->expectException(TokenMismatchException::class);
        $middleware->handle($request, fn () => response('ok'));
    }

    public function test_forms_render_csrf_token(): void
    {
        $this->get('/login')->assertSee('name="_token"', false);
        $this->actingAs($this->admin())->get('/admin/posyandu/create')->assertSee('name="_token"', false);
    }

    public function test_idor_kader_cannot_access_other_posyandu_records(): void
    {
        $kader = $this->kader();
        $foreign = Schedule::factory()->create();

        $this->actingAs($kader)->get("/kader/jadwal/{$foreign->id}")->assertForbidden();
        $this->get('/admin/posyandu/'.$foreign->posyandu_id)->assertForbidden();
    }

    public function test_kader_cannot_change_own_assignment_role_or_email(): void
    {
        $kader = $this->kader(null, ['email' => 'kader@test.id']);
        $other = Posyandu::factory()->create();

        $this->actingAs($kader)->put('/akun/profil', [
            'name' => 'Nama Baru',
            'email' => 'baru@test.id',
            'posyandu_id' => $other->id,
            'role' => 'admin',
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $kader->refresh();
        $this->assertSame('Nama Baru', $kader->name);
        $this->assertSame('kader@test.id', $kader->email);
        $this->assertNotSame($other->id, $kader->posyandu_id);
        $this->assertSame(UserRole::Kader, $kader->role);
    }

    public function test_mass_assignment_protection_on_models(): void
    {
        $user = new User(['name' => 'X', 'email' => 'x@test.id', 'password' => 'abc12345', 'role' => 'admin', 'posyandu_id' => 5, 'is_active' => false]);
        $this->assertNull($user->role);
        $this->assertNull($user->posyandu_id);

        $schedule = new Schedule(['title' => 'X', 'posyandu_id' => 5, 'created_by' => 1]);
        $this->assertNull($schedule->posyandu_id);
        $this->assertNull($schedule->created_by);

        $article = new Article(['title' => 'X', 'author_id' => 1, 'slug' => 'hack']);
        $this->assertNull($article->author_id);
        $this->assertNull($article->slug);
    }

    public function test_passwords_are_hashed_and_hidden(): void
    {
        $admin = $this->admin();

        $this->assertStringStartsWith('$2y$', $admin->getRawOriginal('password'));
        $this->assertArrayNotHasKey('password', $admin->toArray());
        $this->assertArrayNotHasKey('remember_token', $admin->toArray());
    }

    public function test_article_author_cannot_be_spoofed(): void
    {
        $admin = $this->admin();
        $other = $this->admin();

        $this->actingAs($admin)->post('/admin/artikel', $this->articlePayload(['author_id' => $other->id, 'slug' => 'slug-palsu']));

        $article = Article::query()->firstOrFail();
        $this->assertSame($admin->id, $article->author_id);
        $this->assertNotSame('slug-palsu', $article->slug);
    }
}
