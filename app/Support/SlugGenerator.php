<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * @param  Closure(string): bool  $exists  mengembalikan true bila slug sudah dipakai
     */
    public function unique(string $source, Closure $exists, int $maxLength = 160): string
    {
        $base = Str::limit(Str::slug($source), $maxLength, '') ?: Str::lower(Str::random(8));
        $slug = $base;
        $i = 2;

        while ($exists($slug)) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
