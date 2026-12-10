<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk Pengelola');
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = $this->admin(['email' => 'admin@test.id']);

        $this->post('/login', ['email' => 'admin@test.id', 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);
    }

    public function test_kader_can_login_and_is_redirected_to_kader_dashboard(): void
    {
        $kader = $this->kader(null, ['email' => 'kader@test.id']);

        $this->post('/login', ['email' => 'KADER@test.id ', 'password' => 'password123'])
            ->assertRedirect(route('kader.dashboard'));

        $this->assertAuthenticatedAs($kader);
    }

    public function test_wrong_password_is_rejected_with_generic_message(): void
    {
        $this->admin(['email' => 'admin@test.id']);

        $this->from('/login')->post('/login', ['email' => 'admin@test.id', 'password' => 'salah123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau password tidak sesuai.']);

        $this->assertGuest();
    }

    public function test_unknown_email_gets_same_generic_message(): void
    {
        $this->post('/login', ['email' => 'tidakada@test.id', 'password' => 'password123'])
            ->assertSessionHasErrors(['email' => 'Email atau password tidak sesuai.']);
        $this->assertGuest();
    }

    public function test_inactive_account_cannot_login(): void
    {
        $this->kader(null, ['email' => 'off@test.id', 'is_active' => false]);

        $this->post('/login', ['email' => 'off@test.id', 'password' => 'password123'])
            ->assertSessionHasErrors(['email' => 'Akun Anda nonaktif. Hubungi Admin.']);
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failures(): void
    {
        RateLimiter::clear('x');
        $this->admin(['email' => 'admin@test.id']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'admin@test.id', 'password' => 'salah']);
        }

        $response = $this->post('/login', ['email' => 'admin@test.id', 'password' => 'password123']);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_login_validates_required_fields(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs($this->admin())->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        foreach (['/admin', '/admin/posyandu', '/admin/artikel', '/kader', '/kader/jadwal', '/akun'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_user_visiting_login_is_redirected_to_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/login')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->kader())->get('/login')->assertRedirect(route('kader.dashboard'));
    }

    public function test_account_deactivated_mid_session_is_logged_out(): void
    {
        $kader = $this->kader();
        $this->actingAs($kader)->get('/kader')->assertOk();

        $kader->forceFill(['is_active' => false])->save();

        $this->get('/kader')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_there_is_no_public_registration_route(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['email' => 'x@test.id'])->assertNotFound();
    }
}
