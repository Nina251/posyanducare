<?php

namespace App\Support;

/**
 * Akses ke data referensi wilayah di config/regions.php (BR-030).
 */
class RegionDirectory
{
    /** @return array<string, array<string, array<string, list<string>>>> */
    public function tree(): array
    {
        return config('regions', []);
    }

    /** @return list<string> */
    public function provinces(): array
    {
        return array_keys($this->tree());
    }

    /** @return list<string> */
    public function cities(?string $province = null): array
    {
        if ($province !== null) {
            return array_keys($this->tree()[$province] ?? []);
        }

        $cities = [];
        foreach ($this->tree() as $provinceCities) {
            array_push($cities, ...array_keys($provinceCities));
        }

        return $cities;
    }

    /** @return list<string> */
    public function districts(string $province, string $city): array
    {
        return array_keys($this->tree()[$province][$city] ?? []);
    }

    /** @return list<string> */
    public function villages(string $province, string $city, string $district): array
    {
        return $this->tree()[$province][$city][$district] ?? [];
    }

    public function isValid(?string $province, ?string $city, ?string $district, ?string $village): bool
    {
        if (! $province || ! $city || ! $district || ! $village) {
            return false;
        }

        return in_array($village, $this->villages($province, $city, $district), true);
    }
}
