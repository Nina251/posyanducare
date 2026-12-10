<?php

namespace Tests\Feature\Admin;

use App\Models\Posyandu;
use App\Models\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PosyanduManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_posyandu_with_slug_photo_and_activity_log(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/admin/posyandu', $this->posyanduPayload([
            'photo' => UploadedFile::fake()->image('foto.jpg', 400, 300),
        ]));

        $posyandu = Posyandu::query()->firstOrFail();
        $response->assertRedirect(route('admin.posyandu.show', $posyandu));
        $this->assertSame('posyandu-uji-coba', $posyandu->slug);
        $this->assertTrue($posyandu->is_active);
        Storage::disk('public')->assertExists($posyandu->photo_path);
        $this->assertDatabaseHas('activity_logs', ['action' => 'created', 'subject_type' => 'posyandu', 'subject_id' => $posyandu->id, 'user_id' => $admin->id]);
    }

    public function test_validation_rejects_invalid_region_combination_and_duplicates(): void
    {
        $admin = $this->admin();
        Posyandu::factory()->create(['name' => 'Posyandu Ganda']);

        $this->actingAs($admin)->post('/admin/posyandu', $this->posyanduPayload(['district' => 'Klojen', 'village' => 'Arjosari']))
            ->assertSessionHasErrors('village');
        $this->post('/admin/posyandu', $this->posyanduPayload(['name' => 'Posyandu Ganda']))
            ->assertSessionHasErrors('name');
        $this->post('/admin/posyandu', $this->posyanduPayload(['name' => '', 'address' => '', 'contact_email' => 'bukan-email']))
            ->assertSessionHasErrors(['name', 'address', 'contact_email']);
        $this->post('/admin/posyandu', $this->posyanduPayload(['photo' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('posyandus', 1);
    }

    public function test_admin_can_update_and_deactivate_posyandu(): void
    {
        $posyandu = Posyandu::factory()->create(['name' => 'Posyandu Lama']);

        $this->actingAs($this->admin())->put("/admin/posyandu/{$posyandu->id}", $this->posyanduPayload(['name' => 'Posyandu Baru', 'is_active' => '0']))
            ->assertRedirect();

        $posyandu->refresh();
        $this->assertSame('Posyandu Baru', $posyandu->name);
        $this->assertSame('posyandu-baru', $posyandu->slug);
        $this->assertFalse($posyandu->is_active);
        $this->assertDatabaseHas('activity_logs', ['action' => 'deactivated', 'subject_id' => $posyandu->id]);
    }

    public function test_updating_with_same_name_does_not_trigger_unique_error(): void
    {
        $posyandu = Posyandu::factory()->create(['name' => 'Posyandu Tetap']);

        $this->actingAs($this->admin())->put("/admin/posyandu/{$posyandu->id}", $this->posyanduPayload(['name' => 'Posyandu Tetap']))
            ->assertSessionHasNoErrors();
    }

    public function test_search_city_and_status_filters_with_pagination(): void
    {
        Posyandu::factory()->create(['name' => 'Posyandu Melati', 'city' => 'Kota Malang', 'district' => 'Klojen', 'village' => 'Kauman']);
        Posyandu::factory()->inactive()->create(['name' => 'Posyandu Mawar', 'city' => 'Kota Batu', 'district' => 'Batu', 'village' => 'Sisir']);
        Posyandu::factory()->count(9)->create();

        $this->actingAs($this->admin());
        $this->get('/admin/posyandu?search=Melati')->assertSee('Posyandu Melati')->assertDontSee('Posyandu Mawar');
        $this->get('/admin/posyandu?city=Kota+Batu&status=nonaktif')->assertSee('Posyandu Mawar')->assertDontSee('Posyandu Melati');
        $this->get('/admin/posyandu')->assertViewHas('posyandus', fn ($p) => $p->total() === 11 && $p->count() === 8);
        $this->get('/admin/posyandu?page=2')->assertViewHas('posyandus', fn ($p) => $p->count() === 3);
    }

    public function test_posyandu_without_dependents_can_be_deleted(): void
    {
        $posyandu = Posyandu::factory()->create();

        $this->actingAs($this->admin())->delete("/admin/posyandu/{$posyandu->id}")->assertRedirect(route('admin.posyandu.index'));
        $this->assertModelMissing($posyandu);
    }

    public function test_posyandu_with_dependents_cannot_be_deleted(): void
    {
        $posyandu = Posyandu::factory()->create();
        Schedule::factory()->for($posyandu)->create();

        $this->actingAs($this->admin())->delete("/admin/posyandu/{$posyandu->id}")->assertSessionHasErrors('delete');
        $this->assertModelExists($posyandu);

        $withKader = Posyandu::factory()->create();
        $this->kader($withKader);
        $this->delete("/admin/posyandu/{$withKader->id}")->assertSessionHasErrors('delete');
        $this->assertModelExists($withKader);
    }
}
