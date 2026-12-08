
@extends('layouts.guest')

@section('title', 'Şifremi Sıfırla')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Yeni şifre belirleyin</h1>

    <p class="mt-1 text-sm text-neutral-400">
        Hesabınız için yeni bir şifre oluşturun.
    </p>

    <form method="POST" action="{{ route('auth.reset-password.submit') }}" class="mt-6 space-y-5">
        @csrf
<input type="hidden" name="token" value="{{ $token }}">
        {{-- Token --}}

        {{-- Email --}}
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-300">
                E-posta
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', request('email')) }}"
                required
                autofocus
                class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600"
                placeholder="ornek@mail.com"
            >

            @error('email')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- New Password --}}
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-300">
                Yeni Şifre
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600"
                placeholder="Yeni şifreniz"
            >

            @error('password')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
@error('token')
    <p class="text-sm text-red-500">{{ $message }}</p>
@enderror
        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-neutral-300">
                Yeni Şifre Tekrar
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600"
                placeholder="Yeni şifrenizi tekrar girin"
            >
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-red-600 py-2.5 font-medium text-white transition hover:bg-red-500"
        >
            Şifremi Sıfırla
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-neutral-400">
        Şifrenizi hatırladınız mı?
        <a href="{{ route('login') }}" class="font-medium text-red-500 hover:text-red-400">
            Giriş Yap
        </a>
    </p>
@endsection
