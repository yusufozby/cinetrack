<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
            'password_confirmation' => ['required'],
        ];
    }

    /**
     * Doğrulamadan sonra sunucu tarafında eklenen alanlar.
     */
    public function validated($key = null, $default = null)
    {
        $data = parent::validated();

        $data['role'] = 'customer';
        $data['verify_code'] = (string) random_int(100000, 999999);
        $data['verify_code_expires_at'] = now()->addMinutes(10);

        unset($data['password_confirmation']);

        return data_get($data, $key, $default);
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Ad soyad zorunludur.',
            'email.required' => 'E-posta adresi zorunludur.',
            'email.email'    => 'Geçerli bir e-posta adresi girin.',
            'email.unique'   => 'Bu e-posta adresi zaten kayıtlı.',
            'phone.string'   => 'Telefon numarası geçersiz.',

            'password.required'      => 'Şifre zorunludur.',
            'password.confirmed'     => 'Şifreler eşleşmiyor.',
            'password.min'           => 'Şifre en az :min karakter olmalıdır.',
            'password.mixed'         => 'Şifre en az bir büyük ve bir küçük harf içermelidir.',
            'password.letters'       => 'Şifre en az bir harf içermelidir.',
            'password.numbers'       => 'Şifre en az bir rakam içermelidir.',
            'password.symbols'       => 'Şifre en az bir sembol içermelidir.',
            'password.uncompromised' => 'Bu şifre veri sızıntılarında görülmüş, lütfen farklı bir şifre seçin.',

            'password_confirmation.required' => 'Şifre tekrarı zorunludur.',
        ];
    }
}
