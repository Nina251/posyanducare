<?php

namespace App\Http\Requests\Concerns;

use App\Enums\PublicationStatus;
use App\Enums\ScheduleStatus;
use Illuminate\Validation\Rule;

trait ScheduleRules
{
    protected function scheduleRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(ScheduleStatus::class)],
            'publication_status' => ['required', Rule::enum(PublicationStatus::class)],
        ];
    }

    /** Input jam dari database berformat H:i:s; normalisasi ke H:i. */
    protected function normalizeTimes(): void
    {
        foreach (['start_time', 'end_time'] as $field) {
            $value = $this->input($field);
            if (is_string($value) && preg_match('/^\d{2}:\d{2}:\d{2}$/', $value)) {
                $this->merge([$field => substr($value, 0, 5)]);
            }
        }
    }

    public function attributes(): array
    {
        return [
            'posyandu_id' => 'Posyandu',
            'title' => 'nama kegiatan',
            'date' => 'tanggal',
            'start_time' => 'jam mulai',
            'end_time' => 'jam selesai',
            'location' => 'lokasi kegiatan',
            'description' => 'deskripsi',
            'status' => 'status kegiatan',
            'publication_status' => 'status publikasi',
        ];
    }

    public function messages(): array
    {
        return ['end_time.after' => 'Jam selesai harus lebih besar dari jam mulai.'];
    }
}
