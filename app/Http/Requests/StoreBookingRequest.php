<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'concert_id' => ['required', 'exists:concerts,id'],
            'ticket_category_id' => ['required', 'exists:ticket_categories,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'payment_method' => [
                'required',
                Rule::in([
                    'QRIS',
                    'VA_BCA',
                    'VA_MANDIRI',
                    'VA_BRI',
                    'EWALLET_GOPAY',
                    'EWALLET_DANA',
                    'EWALLET_OVO',
                ]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak valid.',
        ];
    }
}