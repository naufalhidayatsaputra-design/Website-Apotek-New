<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:0', 'max:2000000000'],
            'description' => ['required', 'string', 'max:5000'],
            'expired' => ['required', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        // Obat baru tidak boleh langsung kedaluwarsa. Saat mengedit data lama,
        // tanggal yang sudah lewat tidak memblokir perubahan field lain.
        if ($this->isMethod('POST')) {
            $rules['expired'][] = 'after_or_equal:today';
        }

        return $rules;
    }
}
