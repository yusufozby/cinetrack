<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'seats' => 'required|array|min:1|max:8',
            'seats.*.seat_id' =>  'required|integer|distinct|exists:seats,id',
            'seats.*.ticket_type_id' => 'required|integer|exists:ticket_types,id'
        ];
    }

    public function messages(): array
    {
        return [
            'seats.required' => 'En az bir koltuk seçmelisiniz.',
            'seats.min' => 'En az bir koltuk seçmelisiniz.',
            'seats.max' => 'En fazla 8 koltuk seçebilirsiniz.',

            'seats.*.seat_id.required' => 'Koltuk seçimi zorunludur.',
            'seats.*.seat_id.exists' => 'Seçilen koltuk bulunamadı.',
            'seats.*.seat_id.distinct' => 'Aynı koltuğu birden fazla seçemezsiniz.',

            'seats.*.ticket_type_id.required' => 'Bilet türü seçmelisiniz.',
            'seats.*.ticket_type_id.exists' => 'Seçilen bilet türü bulunamadı.',
        ];
    }
}
