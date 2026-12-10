<?php

namespace Tests\Feature\Admin;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_draft_article_with_author_and_unique_slug(): void
    {
        $admin = $this->admin();
        Article::factory()->create(['title' => 'Membaca Grafik KMS', 'slug' => 'membaca-grafik-kms']);

        $this->actingAs($admin)->post('/admin/artikel', $this->articlePayload())->assertRedirect();

        $article = Article::query()->latest('id')->firstOrFail();
        $this->assertSame($admin->id, $article->author_id);
        $this->assertSame(ArticleStatus::Draft, $article->status);
        $this->assertNotSame('membaca-grafik-kms', $article->slug);
        $this->assertStringStartsWith('membaca-grafik-kms', $article->slug);
    }

    public function test_article_content_is_sanitized(): void
    {
        $this->actingAs($this->admin())->post('/admin/artikel', $this->articlePayload([
            'content' => '<p onclick="alert(1)">Aman</p><script>alert("xss")</script><a href="javascript:alert(1)">tautan</a><img src=x onerror=alert(1)>',
        ]));

        $content = Article::query()->firstOrFail()->content;
        $this->assertStringContainsString('Aman', $content);
        $this->assertStringNotContainsString('<script', $content);
        $this->assertStringNotContainsString('onclick', $content);
        $this->assertStringNotContainsString('javascript:', $content);
        $this->assertStringNotContainsString('onerror', $content);
    }

    public function test_article_validation(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/artikel', $this->articlePayload(['excerpt' => str_repeat('a', 221)]))->assertSessionHasErrors('excerpt');
        $this->post('/admin/artikel', $this->articlePayload(['sources' => '', 'category' => 'x', 'status' => 'arsip', 'published_at' => '']))
            ->assertSessionHasErrors(['sources', 'category', 'status', 'published_at']);
        $this->post('/admin/artikel', $this->articlePayload(['thumbnail' => UploadedFile::fake()->create('a.gif', 10, 'image/gif')]))->assertSessionHasErrors('thumbnail');
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_publish_and_unpublish(): void
    {
        $article = Article::factory()->draft()->create(['published_at' => null]);
        $this->actingAs($this->admin());

        $this->patch("/admin/artikel/{$article->id}/terbitkan")->assertRedirect();
        $article->refresh();
        $this->assertSame(ArticleStatus::Published, $article->status);
        $this->assertNotNull($article->published_at);

        $this->patch("/admin/artikel/{$article->id}/draf")->assertRedirect();
        $this->assertSame(ArticleStatus::Draft, $article->fresh()->status);
        $this->assertDatabaseHas('activity_logs', ['subject_type' => 'article', 'action' => 'published']);
        $this->assertDatabaseHas('activity_logs', ['subject_type' => 'article', 'action' => 'unpublished']);
    }

    public function test_update_with_thumbnail_and_delete(): void
    {
        Storage::fake('public');
        $article = Article::factory()->create();
        $this->actingAs($this->admin());

        $this->put("/admin/artikel/{$article->id}", $this->articlePayload(['status' => 'published', 'thumbnail' => UploadedFile::fake()->image('t.png')]))
            ->assertSessionHasNoErrors();
        $path = $article->fresh()->thumbnail_path;
        Storage::disk('public')->assertExists($path);

        $this->delete("/admin/artikel/{$article->id}")->assertRedirect(route('admin.artikel.index'));
        $this->assertModelMissing($article);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_search_category_status_filters(): void
    {
        Article::factory()->create(['title' => 'Gizi Seimbang Balita', 'category' => 'gizi_nutrisi']);
        Article::factory()->draft()->create(['title' => 'Imunisasi Lengkap', 'category' => 'kesehatan_anak']);

        $this->actingAs($this->admin());
        $this->get('/admin/artikel?search=Gizi')->assertSee('Gizi Seimbang Balita')->assertDontSee('Imunisasi Lengkap');
        $this->get('/admin/artikel?category=kesehatan_anak')->assertSee('Imunisasi Lengkap')->assertDontSee('Gizi Seimbang Balita');
        $this->get('/admin/artikel?status=draft')->assertSee('Imunisasi Lengkap')->assertDontSee('Gizi Seimbang Balita');
    }
}
