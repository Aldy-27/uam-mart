<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
        /** @var Product $product */
        $product = $this->route('product');
        $isTitipan = $this->input('ownership_type') === Product::OWNERSHIP_TITIPAN;

        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('products', 'code')->ignore($product->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'unit' => ['required', 'string', 'max:30'],
            'ownership_type' => ['required', 'string', Rule::in([Product::OWNERSHIP_KOPMA, Product::OWNERSHIP_TITIPAN])],
            'consignor_id' => $isTitipan
                ? [
                    'required',
                    'integer',
                    Rule::exists('vendors', 'id')->where(fn ($query) => $query->where('type', Vendor::TYPE_PENITIP)),
                ]
                : ['nullable'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'consignment_price' => $isTitipan
                ? ['required', 'numeric', 'min:0']
                : ['nullable', 'numeric', 'min:0'],
            'selling_price' => $isTitipan
                ? ['required', 'numeric', 'min:0', 'gte:consignment_price']
                : ['required', 'numeric', 'min:0'],
            'min_stock' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode barang wajib diisi.',
            'code.unique' => 'Kode barang ini sudah digunakan.',
            'name.required' => 'Nama barang wajib diisi.',
            'unit.required' => 'Satuan barang wajib diisi.',
            'consignor_id.required' => 'Penitip wajib dipilih untuk barang titipan.',
            'consignor_id.exists' => 'Penitip yang dipilih tidak valid.',
            'consignment_price.required' => 'Harga setor wajib diisi untuk barang titipan.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.gte' => 'Harga jual tidak boleh lebih rendah dari harga setor penitip.',
        ];
    }
}

