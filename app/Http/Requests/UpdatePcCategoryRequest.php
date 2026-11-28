<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePcCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pc_categories', 'name')->ignore($this->pc_category),
            ],
            'hourly_rate' => ['required', 'integer', 'min:1000'],
            'member_hourly_rate' => ['nullable', 'integer', 'min:500', 'lte:hourly_rate'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom validation error messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Nama kategori sudah terdaftar, gunakan nama lain.',
            'hourly_rate.required' => 'Tarif reguler per jam wajib diisi.',
            'hourly_rate.integer' => 'Tarif reguler harus berupa angka bulat.',
            'hourly_rate.min' => 'Tarif reguler minimal Rp 1.000 per jam.',
            'member_hourly_rate.integer' => 'Tarif member harus berupa angka bulat.',
            'member_hourly_rate.min' => 'Tarif member minimal Rp 500 per jam.',
            'member_hourly_rate.lte' => 'Tarif member tidak boleh lebih mahal daripada tarif reguler.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
        ];
    }
}
