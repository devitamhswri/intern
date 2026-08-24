<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255', 'regex:/[a-zA-Z]/'],
            'sku' => [
                'required',
                'string',
                Rule::unique('products', 'sku')->ignore($this->product),
            ],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'name.min' => 'Nama produk minimal 3 karakter.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'name.regex' => 'Nama produk harus mengandung huruf, tidak boleh hanya angka atau simbol.',
            'sku.required' => 'SKU wajib diisi.',
            'sku.unique' => 'SKU ini sudah digunakan produk lain, gunakan SKU yang berbeda.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga minimal Rp 1, tidak boleh 0 atau minus.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh minus.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
        ];
    }
}