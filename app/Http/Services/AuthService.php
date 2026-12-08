<?php

namespace App\Http\Services;

use App\Mail\VerificationCodeMail;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class AuthService
{
    private const CODE_EXPIRES_IN_MINUTES = 10;

    /* ---------- Giriş ---------- */

    public function attempt(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    /* ---------- E-posta doğrulama ---------- */

    public function sendVerificationCode(User $user): void
    {
        $user->update([
            'verify_code' => str_pad(
                (string) random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            ),
            'verify_code_expires_at' => now()->addMinutes(
                self::CODE_EXPIRES_IN_MINUTES
            ),
        ]);

        Mail::to($user->email)->send(
            new VerificationCodeMail(
                $user,
                self::CODE_EXPIRES_IN_MINUTES
            )
        );
    }

    /**
     * @throws ValidationException
     */
    public function verifyCode(User $user, string $code): void
    {
        if (!$user->verify_code || !$user->verify_code_expires_at) {
            throw ValidationException::withMessages([
                'code' => 'Geçerli bir doğrulama kodu bulunamadı. Lütfen yeni kod isteyin.',
            ]);
        }

        if ($user->verify_code_expires_at < now()) {
            throw ValidationException::withMessages([
                'code' => 'Doğrulama kodunun süresi dolmuş.',
            ]);
        }

        if (!hash_equals((string) $user->verify_code, $code)) {
            throw ValidationException::withMessages([
                'code' => 'Doğrulama kodu hatalı.',
            ]);
        }

        $user->update([
            'email_verified_at' => now(),
            'verify_code' => null,
            'verify_code_expires_at' => null,
        ]);
    }

    /* ---------- Şifre Sıfırlama ---------- */

    public function sendResetPasswordEmail(User $user): void
    {
        $token = Password::broker()->createToken($user);

        $link = route('auth.reset-password', [
            'token' => $token,
            'email' => $user->email,
        ]);

        Mail::to($user->email)->send(
            new ResetPasswordMail($link)
        );
    }

    /**
     * @throws ValidationException
     */
    public function resetPassword(array $data): void
    {
        $resetToken = DB::table('password_reset_tokens')
            ->where('email', $data['email'])
            ->first();

        if (!$resetToken) {
            throw ValidationException::withMessages([
                'email' => 'Şifre sıfırlama isteği bulunamadı.',
            ]);
        }

        if (!Hash::check($data['token'], $resetToken->token)) {
            throw ValidationException::withMessages([
                'token' => 'Geçersiz şifre sıfırlama bağlantısı.',
            ]);
        }

        $broker = config('auth.defaults.passwords');
        $expire = config("auth.passwords.{$broker}.expire", 60);

        if (now()->greaterThan(
            Carbon::parse($resetToken->created_at)->addMinutes($expire)
        )) {
            DB::table('password_reset_tokens')
                ->where('email', $data['email'])
                ->delete();

            throw ValidationException::withMessages([
                'email' => 'Şifre sıfırlama bağlantısının süresi dolmuş.',
            ]);
        }

        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'Kullanıcı bulunamadı.',
            ]);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $data['email'])
            ->delete();
    }

    /* ---------- Google ---------- */

    public function isGoogleEmailVerified(SocialiteUser $googleUser): bool
    {
        return (bool) ($googleUser->user['email_verified'] ?? false);
    }

    public function findOrCreateGoogleUser(SocialiteUser $googleUser): User
    {
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            return User::create([
                'name' => $googleUser->getName()
                    ?? $googleUser->getNickname(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(40)),
                'email_verified_at' => now(),
            ]);
        }

        if (!$user->email_verified_at) {
            $user->update([
                'email_verified_at' => now(),
            ]);
        }

        return $user;
    }
}
