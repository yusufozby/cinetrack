
@extends('layouts.guest')

@section('title', 'Şifremi Unuttum')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Şifrenizi mi unuttunuz?</h1>

    <p class="mt-2 text-sm leading-relaxed text-neutral-400">
        E-posta adresinizi girin. Şifrenizi sıfırlayabilmeniz için
        size bir bağlantı gönderelim.
    </p>

    @if (session('success'))
        <div class="mt-5 rounded-lg border border-green-800 bg-green-950/40 px-4 py-3 text-sm text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
    {{-- action="{{ route('password.email') }}"  --}}
    class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-300">
                E-posta
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                placeholder="ornek@mail.com"
                class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600"
            >

            @error('email')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-red-600 py-2.5 font-medium text-white transition hover:bg-red-500"
        >
            Şifre Sıfırlama Bağlantısı Gönder
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-neutral-400">
        Şifrenizi hatırladınız mı?
        <a
            href="{{ route('login') }}"
            class="font-medium text-red-500 transition hover:text-red-400"
        >
            Giriş yapın
        </a>
    </p>
@endsection
