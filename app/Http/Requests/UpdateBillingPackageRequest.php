<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBillingPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pc_category_id' => ['required', 'exists:pc_categories,id'],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('billing_packages', 'name')
                    ->where('pc_category_id', $this->input('pc_category_id'))
                    ->ignore($this->billing_package),
            ],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:1440'],
            'price' => ['required', 'integer', 'min:1000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'pc_category_id.required' => 'Kategori PC wajib dipilih.',
            'pc_category_id.exists' => 'Kategori PC yang dipilih tidak valid.',
            'name.required' => 'Nama paket billing wajib diisi.',
            'name.string' => 'Nama paket billing harus berupa teks.',
            'name.max' => 'Nama paket billing maksimal 100 karakter.',
            'name.unique' => 'Nama paket billing sudah ada pada kategori PC ini, gunakan nama lain.',
            'duration_minutes.required' => 'Durasi paket wajib diisi.',
            'duration_minutes.integer' => 'Durasi paket harus berupa angka bulat.',
            'duration_minutes.min' => 'Durasi paket minimal 15 menit.',
            'duration_minutes.max' => 'Durasi paket maksimal 1440 menit (24 jam).',
            'price.required' => 'Harga paket wajib diisi.',
            'price.integer' => 'Harga paket harus berupa angka bulat.',
            'price.min' => 'Harga paket minimal Rp 1.000.',
            'is_active.boolean' => 'Nilai status aktif tidak valid.',
        ];
    }
}
