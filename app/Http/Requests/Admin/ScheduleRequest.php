<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\ScheduleRules;
use App\Models\Schedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleRequest extends FormRequest
{
    use ScheduleRules;

    public function authorize(): bool
    {
        $schedule = $this->route('schedule');

        return $schedule instanceof Schedule
            ? $this->user()->can('update', $schedule)
            : $this->user()->can('create', Schedule::class);
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeTimes();
    }

    public function rules(): array
    {
        return ['posyandu_id' => ['required', 'integer', Rule::exists('posyandus', 'id')]] + $this->scheduleRules();
    }
}
