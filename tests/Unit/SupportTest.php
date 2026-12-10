<?php

namespace Tests\Unit;

use App\Support\ArticleContentSanitizer;
use App\Support\RegionDirectory;
use App\Support\SlugGenerator;
use Tests\TestCase;

class SupportTest extends TestCase
{
    public function test_region_directory_validates_hierarchy(): void
    {
        $regions = new RegionDirectory;

        $this->assertTrue($regions->isValid('Jawa Timur', 'Kota Malang', 'Klojen', 'Kauman'));
        $this->assertFalse($regions->isValid('Jawa Timur', 'Kota Malang', 'Klojen', 'Arjosari'));
        $this->assertFalse($regions->isValid('Jawa Tengah', 'Kota Malang', 'Klojen', 'Kauman'));
        $this->assertFalse($regions->isValid(null, null, null, null));
        $this->assertContains('Kota Batu', $regions->cities('Jawa Timur'));
    }

    public function test_sanitizer_keeps_allowed_markup_and_strips_dangerous(): void
    {
        $clean = (new ArticleContentSanitizer)->sanitize('<h2>Judul</h2><p><strong>Tebal</strong> <a href="https://kemkes.go.id">tautan</a></p><iframe src="x"></iframe><p style="color:red" onmouseover="x()">t</p>');

        $this->assertStringContainsString('<h2>Judul</h2>', $clean);
        $this->assertStringContainsString('<strong>Tebal</strong>', $clean);
        $this->assertStringContainsString('href="https://kemkes.go.id"', $clean);
        $this->assertStringNotContainsString('iframe', $clean);
        $this->assertStringNotContainsString('onmouseover', $clean);
        $this->assertStringNotContainsString('style=', $clean);
    }

    public function test_slug_generator_appends_suffix_when_taken(): void
    {
        $taken = ['posyandu-melati', 'posyandu-melati-2'];
        $slug = (new SlugGenerator)->unique('Posyandu Melati', fn (string $s) => in_array($s, $taken, true));

        $this->assertSame('posyandu-melati-3', $slug);
    }
}
