<?php

namespace App\Http\Requests;

use App\Models\Vendor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConsignorRequest extends FormRequest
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
        /** @var Vendor $consignor */
        $consignor = $this->route('consignor');

        return [
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('vendors', 'code')->ignore($consignor->id),
            ],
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
            'code.unique' => 'Kode penitip ini sudah digunakan.',
            'name.required' => 'Nama penitip wajib diisi.',
        ];
    }
}

