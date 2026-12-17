<?php

namespace App\Http\Controllers;

use App\Http\Requests\forgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyCodeRequest;
use App\Http\Services\AuthService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth) {}

    /* ---------- Giriş / Çıkış ---------- */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->safe()->only('email', 'password');

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'E-posta veya şifre hatalı.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('movies.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('movies.index');
    }

    /* ---------- Kayıt ---------- */

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            ...$request->validated(),
            'password' => Hash::make($request->validated('password')),
        ]);

        $this->auth->sendVerificationCode($user);

        session(['2fa_user_id' => $user->id]);

        return redirect()->route('auth.two-factor')
            ->with(
                'success',
                'Kayıt başarılı! Lütfen e-posta adresinize gönderilen doğrulama kodunu girin.'
            );
    }

    public function showVerifyCodeForm()
    {
        if (!session()->has('2fa_user_id')) {
            return redirect()->route('register');
        }

        return view('auth.two-factor');
    }

    public function verifyCode(VerifyCodeRequest $request)
    {
        $user = User::find(session('2fa_user_id'));

        if (!$user) {
            return redirect()->route('register')
                ->withErrors([
                    'email' => 'Kullanıcı bulunamadı.',
                ]);
        }

        $this->auth->verifyCode(
            $user,
            $request->validated('code')
        );

        session()->forget('2fa_user_id');

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('movies.index')
            ->with(
                'success',
                'E-posta adresiniz doğrulandı ve giriş yaptınız.'
            );
    }

    /* ---------- Şifre Sıfırlama ---------- */

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetPasswordEmail(forgotPasswordRequest $request)
    {
        $user = User::where(
            'email',
            $request->validated('email')
        )->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Bu e-posta adresi ile kayıtlı kullanıcı bulunamadı.',
            ]);
        }

        $this->auth->sendResetPasswordEmail($user);

        return redirect()->route('auth.forgot-password')
            ->with(
                'success',
                'Şifre sıfırlama bağlantısı e-posta adresinize gönderildi.'
            );
    }

    public function showResetPassword(Request $request)
    {
        return view('auth.reset-password', [
            'token' => $request->query('token'),
            'email' => $request->query('email'),
        ]);
    }

    public function resetPasswordForm(ResetPasswordRequest $request)
    {
        $this->auth->resetPassword($request->validated());

        return redirect()->route('login')
            ->with(
                'success',
                'Şifreniz başarıyla güncellendi.'
            );
    }

    /* ---------- Doğrulama Kodu Yenileme ---------- */

    public function resendCode()
    {
        $user = User::find(session('2fa_user_id'));

        if (!$user) {
            return redirect()->route('register');
        }

        $this->auth->sendVerificationCode($user);

        return back()->with(
            'success',
            'Yeni doğrulama kodu gönderildi.'
        );
    }

    /* ---------- Google ---------- */

    public function googleRedirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Google ile giriş yapılamadı. Lütfen tekrar deneyin.',
                ]);
        }

        if (!$this->auth->isGoogleEmailVerified($googleUser)) {
            return redirect()->route('register')
                ->withErrors([
                    'email' => 'Google e-posta adresiniz doğrulanmamış.',
                ]);
        }

        $user = $this->auth->findOrCreateGoogleUser($googleUser);

        Auth::login($user, true);

        $request->session()->regenerate();

        return redirect()->route('movies.index');
    }
}
