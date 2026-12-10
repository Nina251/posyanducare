<?php

namespace App\Enums;

enum ArticleCategory: string
{
    case KmsGrowth = 'kms_tumbuh_kembang';
    case Nutrition = 'gizi_nutrisi';
    case ChildDevelopment = 'perkembangan_balita';
    case ChildHealth = 'kesehatan_anak';

    public function label(): string
    {
        return match ($this) {
            self::KmsGrowth => 'KMS & Tumbuh Kembang',
            self::Nutrition => 'Gizi & Nutrisi',
            self::ChildDevelopment => 'Perkembangan Balita',
            self::ChildHealth => 'Kesehatan Anak',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
