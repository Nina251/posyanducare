<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\ServiceRules;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    use ServiceRules;

    public function authorize(): bool
    {
        $service = $this->route('service');

        return $service instanceof Service
            ? $this->user()->can('update', $service)
            : $this->user()->can('create', Service::class);
    }

    public function rules(): array
    {
        return ['posyandu_id' => ['required', 'integer', Rule::exists('posyandus', 'id')]]
            + $this->serviceRules((int) $this->input('posyandu_id'));
    }
}
