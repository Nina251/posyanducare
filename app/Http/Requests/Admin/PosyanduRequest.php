<?php

namespace App\Http\Requests\Admin;

use App\Models\Posyandu;
use App\Support\RegionDirectory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Form Tambah/Ubah Posyandu (FR-ADM-006..009).
 */
class PosyanduRequest extends FormRequest
{
    public function authorize(): bool
    {
        $posyandu = $this->route('posyandu');

        return $posyandu instanceof Posyandu
            ? $this->user()->can('update', $posyandu)
            : $this->user()->can('create', Posyandu::class);
    }

    public function rules(): array
    {
        $posyandu = $this->route('posyandu');

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('posyandus', 'name')->ignore($posyandu?->id)],
            'description' => ['required', 'string', 'max:2000'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'village' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'activity_location' => ['required', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'additional_info' => ['nullable', 'string', 'max:2000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'is_active' => ['required', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:'.config('posyanducare.upload_max_kb.posyandu_photo')],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    /** BR-030: kombinasi wilayah harus valid. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['province', 'city', 'district', 'village'])) {
                    return;
                }

                if (! app(RegionDirectory::class)->isValid($this->input('province'), $this->input('city'), $this->input('district'), $this->input('village'))) {
                    $validator->errors()->add('village', 'Kombinasi provinsi, kota/kabupaten, kecamatan, dan kelurahan tidak valid.');
                }
            },
        ];
    }

    /** Data yang boleh disimpan (tanpa file & flag). */
    public function posyanduData(): array
    {
        return collect($this->validated())->except(['photo', 'remove_photo'])->all();
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama Posyandu',
            'description' => 'deskripsi',
            'province' => 'provinsi',
            'city' => 'kota/kabupaten',
            'district' => 'kecamatan',
            'village' => 'kelurahan',
            'address' => 'alamat lengkap',
            'activity_location' => 'lokasi kegiatan',
            'contact_email' => 'kontak',
            'additional_info' => 'informasi tambahan',
            'is_active' => 'status',
            'photo' => 'foto',
        ];
    }
}
