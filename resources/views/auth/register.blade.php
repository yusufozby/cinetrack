@extends('layouts.guest')

@section('title', 'Kayıt Ol')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Hesap oluşturun</h1>
    <p class="mt-1 text-sm text-neutral-400">Saniyeler içinde kayıt olun, biletinizi hemen alın.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-neutral-300">Ad Soyad</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
            @error('name')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-300">E-posta</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
            @error('email')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="mb-1.5 block text-sm font-medium text-neutral-300">
                Telefon <span class="text-neutral-500">(isteğe bağlı)</span>
            </label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                   class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600"
                   placeholder="05XX XXX XX XX">
            @error('phone')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-300">Şifre</label>
            <input id="password" type="password" name="password" required
                   class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
            @error('password')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-neutral-300">Şifre (tekrar)</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
        </div>

        <button type="submit" onsubmit="{{ route('verification.verify-code') }}"
                class="w-full rounded-lg bg-red-600 py-2.5 font-medium text-white transition hover:bg-red-500">
            Kayıt Ol
        </button>
    </form>

<a href="{{ route('google.redirect') }}"
   class="mt-6 flex w-full items-center justify-center gap-3 rounded-lg border border-neutral-700 bg-neutral-800 py-3 text-sm font-medium text-white transition hover:bg-neutral-700">

    <svg class="h-5 w-5" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.75 7.18l7.73 6C44.42 37.99 46.98 31.86 46.98 24.55z"/>
        <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.12.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.52 2.56 10.78l7.97-6.19z"/>
        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.15 1.45-4.89 2.3-8.18 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.97 6.19C6.51 42.62 14.62 48 24 48z"/>
    </svg>

    Google ile devam et
</a>



    <p class="mt-6 text-center text-sm text-neutral-400">
        Zaten hesabınız var mı?
        <a href="{{ route('login') }}" class="font-medium text-red-500 hover:text-red-400">Giriş yapın</a>
    </p>


@endsection
