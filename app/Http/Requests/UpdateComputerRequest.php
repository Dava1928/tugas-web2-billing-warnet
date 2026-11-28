<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComputerRequest extends FormRequest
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
        $isInUse = $this->computer?->status === 'in_use';

        return [
            'pc_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('computers', 'pc_number')->ignore($this->computer),
            ],
            'pc_category_id' => [
                $isInUse ? 'nullable' : 'required',
                'exists:pc_categories,id',
            ],
            'specs' => ['required', 'string', 'max:500'],
            'status' => ['nullable', 'in:available,maintenance'],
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
            'pc_number.required' => 'Nomor PC wajib diisi.',
            'pc_number.string' => 'Nomor PC harus berupa teks.',
            'pc_number.max' => 'Nomor PC maksimal 50 karakter.',
            'pc_number.unique' => 'Nomor PC sudah terdaftar, gunakan nomor PC lain.',
            'pc_category_id.required' => 'Kategori PC wajib dipilih.',
            'pc_category_id.exists' => 'Kategori PC yang dipilih tidak valid.',
            'specs.required' => 'Spesifikasi hardware wajib diisi.',
            'specs.string' => 'Spesifikasi hardware harus berupa teks.',
            'specs.max' => 'Spesifikasi hardware maksimal 500 karakter.',
            'status.in' => 'Status unit PC hanya boleh diubah menjadi Available atau Maintenance.',
        ];
    }
}
