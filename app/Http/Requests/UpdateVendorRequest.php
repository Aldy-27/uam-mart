<?php

namespace App\Http\Requests;

use App\Models\Vendor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdminKasir() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Vendor $vendor */
        $vendor = $this->route('vendor');

        return [
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('vendors', 'code')->ignore($vendor->id),
            ],
            'type' => ['required', 'string', Rule::in([Vendor::TYPE_VENDOR, Vendor::TYPE_PENITIP])],
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.unique' => 'Kode vendor/penitip ini sudah digunakan.',
            'type.required' => 'Jenis mitra (Vendor atau Penitip) wajib dipilih.',
            'type.in' => 'Jenis mitra tidak valid.',
            'name.required' => 'Nama vendor/penitip wajib diisi.',
        ];
    }
}

