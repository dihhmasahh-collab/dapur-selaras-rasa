<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CustomOrderOfferRequest extends FormRequest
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
            'offer_price' => ['required', 'numeric', 'min:1', 'max:999999999'],
            'offer_note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
