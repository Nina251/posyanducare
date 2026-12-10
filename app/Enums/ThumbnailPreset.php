<?php

namespace App\Enums;

/**
 * Ilustrasi bawaan untuk thumbnail artikel (Figma: Tulis Artikel).
 */
enum ThumbnailPreset: string
{
    case KmsChart = 'grafik-kms';
    case IsiPiringku = 'isi-piringku';
    case Mpasi = 'mpasi';
    case ToyBlocks = 'balok-mainan';
    case Dacin = 'timbangan-dacin';
    case Thermometer = 'termometer';
    case Handwash = 'cuci-tangan';

    public function label(): string
    {
        return match ($this) {
            self::KmsChart => 'Grafik KMS',
            self::IsiPiringku => 'Isi Piringku',
            self::Mpasi => 'MPASI',
            self::ToyBlocks => 'Balok mainan',
            self::Dacin => 'Timbangan dacin',
            self::Thermometer => 'Termometer',
            self::Handwash => 'Cuci tangan',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
