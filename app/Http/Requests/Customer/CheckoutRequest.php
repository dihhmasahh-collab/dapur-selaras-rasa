<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'delivery_method' => ['required', 'in:delivery,pickup'],
            'delivery_area_id' => ['nullable', 'required_if:delivery_method,delivery', 'integer', 'exists:delivery_areas,id'],
            'address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'recipient_phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'delivery_address' => ['nullable', 'required_if:delivery_method,delivery', 'string', 'max:500'],
            'payment_method' => ['required', 'in:bank_transfer,e_wallet,cod'],
            'payment_scheme' => ['required', 'in:full,dp'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'event_date.required' => 'Tanggal acara wajib dipilih.',
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh di masa lalu.',
            'delivery_area_id.required_if' => 'Pilih area pengiriman.',
            'delivery_address.required_if' => 'Alamat pengiriman wajib diisi.',
        ];
    }
}
