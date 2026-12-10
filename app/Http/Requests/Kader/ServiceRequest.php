<?php

namespace App\Http\Requests\Kader;

use App\Http\Requests\Concerns\ServiceRules;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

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
        return $this->serviceRules((int) $this->user()->posyandu_id);
    }
}
