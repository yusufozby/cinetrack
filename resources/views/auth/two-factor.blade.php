
@extends('layouts.guest')

@section('title', 'E-posta Doğrulama')

@section('content')
    <h1 class="text-2xl font-semibold text-white">E-posta adresinizi doğrulayın</h1>

    <p class="mt-2 text-sm leading-relaxed text-neutral-400">
        E-posta adresinize gönderdiğimiz 6 haneli doğrulama kodunu girin.
    </p>

    @if (session('status'))
        <div class="mt-5 rounded-lg border border-green-800 bg-green-950/40 px-4 py-3 text-sm text-green-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST"
    action="{{ route('verification.verify-code') }}"
    class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="code" class="mb-1.5 block text-sm font-medium text-neutral-300">
                Doğrulama Kodu
            </label>

            <input
                id="code"
                type="text"
                name="code"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                minlength="6"
                autocomplete="one-time-code"
                required
                autofocus
                placeholder="000000"
                class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-3 text-center text-2xl font-semibold tracking-[0.5em] text-white placeholder-neutral-600 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600"
            >

            @error('code')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-red-600 py-2.5 font-medium text-white transition hover:bg-red-500"
        >
            E-postamı Doğrula
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-neutral-400">
            Kod gelmedi mi?
        </p>

        <form method="POST"
        {{-- action="{{ route('verification.resend-code') }}" --}}
         class="mt-2">
            @csrf

            <button
                type="submit"
                class="text-sm font-medium text-red-500 transition hover:text-red-400"
            >
                Yeni kod gönder
            </button>
        </form>
    </div>
@endsection
