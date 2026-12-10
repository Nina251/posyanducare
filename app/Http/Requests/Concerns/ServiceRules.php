<?php

namespace App\Http\Requests\Concerns;

use App\Enums\ServiceCategory;
use App\Models\Service;
use Illuminate\Validation\Rule;

trait ServiceRules
{
    /** BR-023: nama layanan unik dalam satu Posyandu. */
    protected function serviceRules(?int $posyanduId): array
    {
        $service = $this->route('service');

        return [
            'name' => [
                'required', 'string', 'max:150',
                Rule::unique('services', 'name')
                    ->where(fn ($q) => $q->where('posyandu_id', $posyanduId))
                    ->ignore($service instanceof Service ? $service->id : null),
            ],
            'category' => ['required', Rule::enum(ServiceCategory::class)],
            'description' => ['required', 'string', 'max:2000'],
            'preparation' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'posyandu_id' => 'Posyandu',
            'name' => 'nama layanan',
            'category' => 'kategori',
            'description' => 'deskripsi',
            'preparation' => 'persiapan',
            'is_active' => 'status',
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'Layanan dengan nama ini sudah ada di Posyandu tersebut.'];
    }
}
