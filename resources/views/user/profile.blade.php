
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl px-6 py-12">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Hesabım</h1>
        <p class="mt-2 text-sm text-neutral-400">
            Hesap bilgilerinizi görüntüleyin.
        </p>
    </div>

    <div class="rounded-2xl border border-neutral-800 bg-neutral-900 p-6">

        <div class="flex items-center gap-4 border-b border-neutral-800 pb-6">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-red-600/15 text-2xl font-bold text-red-500">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <h2 class="text-xl font-semibold text-white">
                    {{ auth()->user()->name }}
                </h2>
                <p class="mt-1 text-sm text-neutral-400">
                    {{ auth()->user()->email }}
                </p>
            </div>
        </div>

        <div class="space-y-5 py-6">

            <div>
                <p class="text-xs text-neutral-500">Ad Soyad</p>
                <p class="mt-1 text-sm text-white">
                    {{ auth()->user()->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-neutral-500">E-posta</p>
                <p class="mt-1 text-sm text-white">
                    {{ auth()->user()->email }}
                </p>
            </div>

            <div>
                <p class="text-xs text-neutral-500">Kayıt Tarihi</p>
                <p class="mt-1 text-sm text-white">
                    {{ auth()->user()->created_at->format('d.m.Y') }}
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 border-t border-neutral-800 pt-6">

            <a href="{{ route('movies.index') }}"
               class="rounded-lg bg-neutral-800 px-5 py-2.5 text-sm text-white transition hover:bg-neutral-700">
                Ana Sayfa
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-red-500">
                    Çıkış Yap
                </button>
            </form>

        </div>

    </div>
</div>
@endsection
