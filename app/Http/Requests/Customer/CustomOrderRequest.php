<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CustomOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'event_type' => ['required', 'string', 'max:100'],
            'product_type' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'event_date' => ['nullable', 'date', 'after_or_equal:today'],
            'theme' => ['nullable', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:3000'],
            'files' => ['nullable', 'array', 'max:3'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'event_type.required' => 'Jenis acara wajib diisi.',
            'product_type.required' => 'Jenis produk wajib diisi.',
            'description.required' => 'Deskripsi kebutuhan wajib diisi.',
            'files.max' => 'Maksimal 3 foto referensi.',
            'files.*.mimes' => 'Foto referensi harus JPG, PNG, atau WEBP.',
        ];
    }
}
