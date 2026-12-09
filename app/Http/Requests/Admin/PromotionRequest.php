<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PromotionRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:product_discount,category_discount,bundle,flash_sale'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'numeric', 'min:0', $this->input('discount_type') === 'percent' ? 'max:100' : 'max:999999999'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'banner_id' => ['nullable', 'integer', 'exists:banners,id'],
            'target_type' => ['nullable', 'in:product,category'],
            'target_ids' => ['nullable', 'array', 'max:200'],
            'target_ids.*' => ['integer', 'min:1'],
        ];
    }
}
