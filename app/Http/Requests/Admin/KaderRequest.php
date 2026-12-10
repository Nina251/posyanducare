<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Form Tambah/Ubah Kader (FR-ADM-012..014). role tidak diterima dari input.
 */
class KaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $kader = $this->route('kader');

        return $kader instanceof User
            ? $this->user()->can('update', $kader)
            : $this->user()->can('create', User::class);
    }

    public function rules(): array
    {
        $kader = $this->route('kader');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($kader?->id)],
            'password' => [$kader ? 'nullable' : 'required', 'string', 'max:255', Password::min(8)->letters()->numbers()],
            'posyandu_id' => ['required', 'integer', Rule::exists('posyandus', 'id')],
            'is_active' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
        }
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'password' => 'password awal',
            'posyandu_id' => 'Posyandu penugasan',
            'is_active' => 'status akun',
        ];
    }
}
