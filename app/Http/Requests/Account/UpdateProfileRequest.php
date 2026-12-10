<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Kader: hanya nama & foto (email/posyandu read-only, BR-010, BR-025).
 */
class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:'.config('posyanducare.upload_max_kb.avatar')],
            'remove_avatar' => ['nullable', 'boolean'],
        ];

        if ($this->user()->isAdmin()) {
            $rules['email'] = ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($this->user()->id)];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'avatar' => 'foto profil'];
    }
}
