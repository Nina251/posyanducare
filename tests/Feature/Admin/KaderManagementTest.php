<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KaderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_kader_with_role_forced_and_password_hashed(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->actingAs($this->admin())->post('/admin/kader', [
            'name' => 'Siti Aminah',
            'email' => 'Siti@Test.ID',
            'password' => 'rahasia123',
            'posyandu_id' => $posyandu->id,
            'is_active' => '1',
            'role' => 'admin', // harus diabaikan
        ])->assertRedirect();

        $kader = User::query()->where('email', 'siti@test.id')->firstOrFail();
        $this->assertSame(UserRole::Kader, $kader->role);
        $this->assertSame($posyandu->id, $kader->posyandu_id);
        $this->assertNotSame('rahasia123', $kader->password);
        $this->assertTrue(Hash::check('rahasia123', $kader->password));
        $this->assertDatabaseHas('activity_logs', ['action' => 'created', 'subject_type' => 'kader', 'subject_id' => $kader->id]);
    }

    public function test_kader_validation(): void
    {
        $existing = $this->kader(null, ['email' => 'ada@test.id']);
        $this->actingAs($this->admin());

        $this->post('/admin/kader', ['name' => 'A', 'email' => 'ada@test.id', 'password' => 'abcd1234', 'posyandu_id' => $existing->posyandu_id, 'is_active' => '1'])
            ->assertSessionHasErrors('email');
        $this->post('/admin/kader', ['name' => 'A', 'email' => 'baru@test.id', 'password' => 'pendek', 'posyandu_id' => $existing->posyandu_id, 'is_active' => '1'])
            ->assertSessionHasErrors('password');
        $this->post('/admin/kader', ['name' => 'A', 'email' => 'baru@test.id', 'password' => 'abcdefgh', 'posyandu_id' => $existing->posyandu_id, 'is_active' => '1'])
            ->assertSessionHasErrors('password');
        $this->post('/admin/kader', ['name' => 'A', 'email' => 'baru@test.id', 'password' => 'abcd1234', 'posyandu_id' => 99999, 'is_active' => '1'])
            ->assertSessionHasErrors('posyandu_id');
        $this->post('/admin/kader', ['name' => 'A', 'email' => 'baru@test.id', 'password' => 'abcd1234', 'is_active' => '1'])
            ->assertSessionHasErrors('posyandu_id');
    }

    public function test_admin_reassigns_and_deactivates_kader_without_changing_password(): void
    {
        $kader = $this->kader();
        $oldHash = $kader->password;
        $target = Posyandu::factory()->create();

        $this->actingAs($this->admin())->put("/admin/kader/{$kader->id}", [
            'name' => $kader->name,
            'email' => $kader->email,
            'password' => '',
            'posyandu_id' => $target->id,
            'is_active' => '0',
        ])->assertSessionHasNoErrors();

        $kader->refresh();
        $this->assertSame($target->id, $kader->posyandu_id);
        $this->assertFalse($kader->is_active);
        $this->assertSame($oldHash, $kader->password);
        $this->assertDatabaseHas('activity_logs', ['subject_type' => 'kader', 'subject_id' => $kader->id, 'action' => 'reassigned']);
    }

    public function test_search_and_filter_kader(): void
    {
        $p = Posyandu::factory()->create();
        $this->kader($p, ['name' => 'Kader Anggrek']);
        $this->kader(null, ['name' => 'Kader Kenanga', 'is_active' => false]);

        $this->actingAs($this->admin());
        $this->get('/admin/kader?search=Anggrek')->assertSee('Kader Anggrek')->assertDontSee('Kader Kenanga');
        $this->get("/admin/kader?posyandu_id={$p->id}")->assertSee('Kader Anggrek')->assertDontSee('Kader Kenanga');
        $this->get('/admin/kader?status=nonaktif')->assertSee('Kader Kenanga')->assertDontSee('Kader Anggrek');
    }

    public function test_admin_can_delete_kader(): void
    {
        $kader = $this->kader();
        $this->actingAs($this->admin())->delete("/admin/kader/{$kader->id}")->assertRedirect(route('admin.kader.index'));
        $this->assertModelMissing($kader);
    }
}
