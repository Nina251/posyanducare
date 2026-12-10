<?php

namespace App\Enums;

enum ServiceCategory: string
{
    case WeighingMeasuring = 'penimbangan_pengukuran';
    case Immunization = 'imunisasi';
    case VitaminA = 'vitamin_a';
    case Pmt = 'pmt';
    case CounselingClass = 'penyuluhan_kelas';
    case PregnantMother = 'ibu_hamil';

    public function label(): string
    {
        return match ($this) {
            self::WeighingMeasuring => 'Penimbangan & Pengukuran',
            self::Immunization => 'Imunisasi',
            self::VitaminA => 'Vitamin A',
            self::Pmt => 'PMT',
            self::CounselingClass => 'Penyuluhan & Kelas',
            self::PregnantMother => 'Ibu Hamil',
        };
    }

    /** Nama ikon untuk frontend (diturunkan dari kategori, tidak disimpan). */
    public function icon(): string
    {
        return match ($this) {
            self::WeighingMeasuring => 'scale',
            self::Immunization => 'syringe',
            self::VitaminA => 'pill',
            self::Pmt => 'utensils',
            self::CounselingClass => 'book-open',
            self::PregnantMother => 'heart',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
