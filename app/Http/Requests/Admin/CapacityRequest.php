<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CapacityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $capacity = $this->route('capacity');

        return [
            'date' => [
                'required', 'date',
                Rule::unique('daily_capacities', 'date')
                    ->where('category_id', $this->input('category_id'))
                    ->ignore($capacity?->id),
            ],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'capacity_max' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.unique' => 'Kapasitas untuk kategori dan tanggal tersebut sudah ada. Ubah data yang sudah ada.',
        ];
    }
}
