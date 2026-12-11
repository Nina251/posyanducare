<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Ikon Lucide (ISC) dari resources/svg/lucide, disisipkan inline agar mewarisi currentColor.
 */
class Icon
{
    /** @var array<string, string> */
    private static array $cache = [];

    public static function svg(string $name, int $size = 18, string $class = '', ?string $label = null): HtmlString
    {
        if (! preg_match('/^[a-z0-9-]+$/', $name)) {
            return new HtmlString('');
        }

        $raw = self::$cache[$name] ??= self::load($name);

        if ($raw === '') {
            return new HtmlString('');
        }

        $a11y = $label !== null
            ? 'role="img" aria-label="'.e($label).'"'
            : 'aria-hidden="true" focusable="false"';

        $svg = preg_replace(
            '/<svg\b[^>]*>/',
            sprintf(
                '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pc-icon %2$s" %3$s>',
                $size,
                e($class),
                $a11y,
            ),
            $raw,
            1,
        );

        return new HtmlString($svg);
    }

    private static function load(string $name): string
    {
        $path = resource_path("svg/lucide/{$name}.svg");

        if (! is_file($path)) {
            return '';
        }

        $content = (string) file_get_contents($path);

        // Buang komentar lisensi & spasi berlebih (lisensi tersedia di folder yang sama).
        return trim((string) preg_replace(['/<!--.*?-->/s', '/\s+/'], ['', ' '], $content));
    }
}
