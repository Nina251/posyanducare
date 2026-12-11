<?php

namespace App\Support;

use App\Enums\ServiceCategory;
use Illuminate\Support\Str;

/**
 * Ikon layanan untuk tampilan. Desain Figma membedakan "Pengukuran Tinggi/Panjang
 * Badan" (penggaris) dari "Penimbangan" (timbangan) walau kategorinya sama;
 * selain itu ikon mengikuti kategori (ServiceCategory::icon()).
 */
class ServiceIcon
{
    public static function for(string $name, ServiceCategory $category): string
    {
        if ($category === ServiceCategory::WeighingMeasuring && Str::contains(Str::lower($name), ['tinggi', 'panjang', 'pengukuran'])) {
            return 'ruler';
        }

        return $category->icon();
    }
}
