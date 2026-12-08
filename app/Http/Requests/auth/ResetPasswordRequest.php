<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ResetPasswordRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
                   'token' => 'required|string',
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()        // en az bir harf
                    ->mixedCase()      // en az bir büyük ve bir küçük harf
                    ->numbers()        // en az bir rakam
                    ->symbols()        // en az bir sembol
                    ->uncompromised(), // veri sızıntılarında geçen şifreleri reddeder
            ],
            'password_confirmation' => ['required'],
        ];
    }

    /**
     * Özel hata mesajları (isteğe bağlı).
     */
    public function messages(): array
    {
        return [
            'email.required' => 'E-posta alanı zorunludur.',
            'email.email'    => 'Geçerli bir e-posta adresi girin.',
            'email.exists'   => 'Bu e-posta adresi ile kayıtlı bir kullanıcı bulunamadı.',
            'password.required'  => 'Şifre alanı zorunludur.',
            'password.confirmed' => 'Şifre ve şifre tekrarı eşleşmiyor.',
            'password.min'       => 'Şifre en az :min karakter olmalıdır.',
            'password.mixed'     => 'Şifre en az bir büyük ve bir küçük harf içermelidir.',
            'password.letters'   => 'Şifre en az bir harf içermelidir.',
            'password.numbers'   => 'Şifre en az bir rakam içermelidir.',
            'password.symbols'   => 'Şifre en az bir sembol içermelidir.',
            'password.uncompromised' => 'Bu şifre veri sızıntılarında görülmüş, lütfen farklı bir şifre seçin.',
            'password_confirmation.required' => 'Şifre tekrarı zorunludur.',
        ];
    }
}
