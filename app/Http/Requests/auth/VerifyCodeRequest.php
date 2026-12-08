<?php
// app/Http/Requests/VerifyCodeRequest.php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class VerifyCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'digits:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Doğrulama kodu zorunludur.',
            'code.digits'   => 'Doğrulama kodu 6 haneli olmalıdır.',
        ];
    }
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $userId = session('2fa_user_id');
            if (!$userId) {
                $validator->errors()->add('code', 'Doğrulama kodu doğrulaması için kullanıcı bulunamadı.');
                return;
            }

            $user = User::find($userId);
            if (!$user) {
                $validator->errors()->add('code', 'Doğrulama kodu doğrulaması için kullanıcı bulunamadı.');
                return;
            }

            if ($user->verify_code !== $this->input('code')) {
                $validator->errors()->add('code', 'Doğrulama kodu hatalı.');
                return;
            }

            if ($user->verify_code_expires_at < now()) {
                $validator->errors()->add('code', 'Doğrulama kodunun süresi dolmuş.');
                return;
            }
        });
    }
}
