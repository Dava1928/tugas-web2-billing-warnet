<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFnbItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => [
                'required',
                'string',
                'max:100',
                Rule::unique('fnb_items', 'name')->ignore($this->fnb_item),
            ],
            'category' => ['required', 'in:makanan,minuman,snack'],
            'price'    => ['required', 'integer', 'min:500'],
            'stock'    => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Nama menu wajib diisi.',
            'name.string'       => 'Nama menu harus berupa teks.',
            'name.max'          => 'Nama menu maksimal 100 karakter.',
            'name.unique'       => 'Nama menu sudah terdaftar, gunakan nama lain.',
            'category.required' => 'Kategori menu wajib dipilih.',
            'category.in'       => 'Kategori menu harus salah satu dari: Makanan, Minuman, atau Snack.',
            'price.required'    => 'Harga satuan wajib diisi.',
            'price.integer'     => 'Harga satuan harus berupa angka bulat.',
            'price.min'         => 'Harga satuan minimal Rp 500.',
            'stock.required'    => 'Jumlah stok wajib diisi.',
            'stock.integer'     => 'Jumlah stok harus berupa angka bulat.',
            'stock.min'         => 'Jumlah stok tidak boleh negatif.',
        ];
    }
}
