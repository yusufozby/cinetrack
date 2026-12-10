<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) $this->route('booking')->user_id === (int) $this->user()?->id;
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'string', 'in:card'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Ödeme yöntemi seçilmedi.',
            'payment_method.in' => 'Geçersiz ödeme yöntemi.',
        ];
    }
}
