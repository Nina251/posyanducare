<?php

namespace Tests\Feature\Account;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_updates_own_name_and_email(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put('/akun/profil', ['name' => 'Admin Baru', 'email' => 'ADMIN.baru@test.id'])->assertSessionHasNoErrors();

        $admin->refresh();
        $this->assertSame('Admin Baru', $admin->name);
        $this->assertSame('admin.baru@test.id', $admin->email);
    }

    public function test_kader_uploads_avatar(): void
    {
        Storage::fake('public');
        $kader = $this->kader();

        $this->actingAs($kader)->put('/akun/profil', ['name' => $kader->name, 'avatar' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($kader->fresh()->avatar_path);

        $this->put('/akun/profil', ['name' => $kader->name, 'avatar' => UploadedFile::fake()->image('big.jpg')->size(3000)])->assertSessionHasErrors('avatar');
    }

    public function test_password_change_requires_current_password_and_strength(): void
    {
        $kader = $this->kader();
        $this->actingAs($kader);

        $this->put('/akun/password', ['current_password' => 'salah', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'])
            ->assertSessionHasErrors('current_password');
        $this->put('/akun/password', ['current_password' => 'password123', 'password' => 'baru12345', 'password_confirmation' => 'beda12345'])
            ->assertSessionHasErrors('password');
        $this->put('/akun/password', ['current_password' => 'password123', 'password' => 'pendek', 'password_confirmation' => 'pendek'])
            ->assertSessionHasErrors('password');

        $this->put('/akun/password', ['current_password' => 'password123', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('baru12345', $kader->fresh()->password));
    }
}
