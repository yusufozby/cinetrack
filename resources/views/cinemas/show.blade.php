
@extends('layouts.app')

@section('title', $cinema->name . ' - Reel Sinema')

@section('content')

<div class="mx-auto max-w-7xl px-4 py-10">

    {{-- Geri dön --}}
    <a href="{{ route('cinemas.index') }}"
       class="mb-8 inline-flex items-center gap-2 text-sm text-neutral-400 transition hover:text-white">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Tüm Sinemalar
    </a>

    {{-- Sinema bilgileri --}}
    <section class="relative mb-12 overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-900">

        <div class="absolute inset-0 bg-gradient-to-br from-red-950/30 via-transparent to-transparent"></div>

        <div class="relative p-7 sm:p-10">

            <div class="flex flex-col justify-between gap-8 md:flex-row md:items-center">

                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-green-800/50 bg-green-950/40 px-3 py-1 text-xs font-medium text-green-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                        Aktif Sinema
                    </span>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        {{ $cinema->name }}
                    </h1>

                    <div class="mt-5 space-y-3 text-sm text-neutral-400">

                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z" stroke-width="1.8"/>
                                <circle cx="12" cy="9" r="2.2" stroke-width="1.8"/>
                            </svg>
                            {{ $cinema->city }} · {{ $cinema->address }}
                        </div>

                        @if($cinema->phone)
                            <div class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 5a2 2 0 0 1 2-2h3l2 5-2 2a11 11 0 0 0 5 5l2-2 5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5Z" stroke-width="1.8" stroke-linejoin="round"/>
                                </svg>
                                {{ $cinema->phone }}
                            </div>
                        @endif

                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:min-w-[280px]">

                    <div class="rounded-xl border border-white/10 bg-black/30 p-5">
                        <p class="text-xs text-neutral-500">Toplam Salon</p>
                        <p class="mt-2 text-3xl font-bold text-white">
                            {{ $cinema->halls->count() }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-white/10 bg-black/30 p-5">
                        <p class="text-xs text-neutral-500">Toplam Seans</p>
                        <p class="mt-2 text-3xl font-bold text-white">
                            {{ $cinema->halls->sum(fn($hall) => $hall->showtimes->count()) }}
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- Seanslar --}}
    <section>

        <div class="mb-7">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-red-500">
                GÖSTERİM PROGRAMI
            </p>

            <h2 class="mt-2 text-2xl font-bold text-white">
                Salonlar ve Seanslar
            </h2>

            <p class="mt-2 text-sm text-neutral-500">
                Bu sinemada gösterimde olan filmleri ve seans saatlerini incele.
            </p>
        </div>

        @forelse($cinema->halls as $hall)

            <div class="mb-6 overflow-hidden rounded-xl border border-neutral-800 bg-neutral-900/40">

                {{-- Salon başlığı --}}
                <div class="flex items-center justify-between border-b border-neutral-800 bg-neutral-900 px-5 py-4">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-600/10 text-red-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.7"/>
                                <path d="M7 4v4m5-4v4m5-4v4M3 12h18" stroke-width="1.7"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-semibold text-white">
                                {{ $hall->name }}
                            </h3>
                            <p class="mt-0.5 text-xs text-neutral-500">
                                {{ $hall->showtimes->count() }} seans
                            </p>
                        </div>

                    </div>

                    <span class="rounded-md border border-neutral-700 px-3 py-1 text-xs text-neutral-400">
                        Salon
                    </span>

                </div>

                {{-- Salon filmleri --}}
                <div class="divide-y divide-neutral-800">

                    @forelse($hall->showtimes as $showtime)

                        <div class="flex flex-col justify-between gap-5 p-5 transition hover:bg-white/[0.02] sm:flex-row sm:items-center">

                            {{-- Film bilgisi --}}
                            <div class="flex items-center gap-4">

                                <div class="flex h-16 w-12 shrink-0 items-center justify-center rounded-lg border border-neutral-700 bg-neutral-800">
                                    <svg class="h-7 w-7 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
                                        <path d="m10 8 6 4-6 4V8Z" stroke-width="1.5" stroke-linejoin="round"/>
                                    </svg>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-white">
                                        {{ $showtime->movie->title }}
                                    </h4>

                                    <p class="mt-1 text-xs text-neutral-500">
                                        {{ \Carbon\Carbon::parse($showtime->starts_at)->format('d.m.Y') }}
                                    </p>
                                </div>

                            </div>

                            {{-- Seans saati --}}
                            <div class="flex items-center justify-between gap-4 sm:justify-end">

                                <div class="rounded-lg border border-neutral-700 bg-neutral-950 px-5 py-3 text-center">
                                    <p class="text-[10px] font-medium uppercase tracking-wider text-neutral-500">
                                        Seans Saati
                                    </p>

                                    <p class="mt-1 text-lg font-bold tabular-nums text-white">
                                        {{ \Carbon\Carbon::parse($showtime->starts_at)->format('H:i') }}
                                    </p>
                                </div>

                                <a href="{{ route('showtimes.seats', $showtime) }}"
                                   class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                                    Bilet Al
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>

                            </div>

                        </div>

                    @empty

                        <div class="px-5 py-10 text-center">
                            <p class="text-sm text-neutral-500">
                                Bu salonda henüz seans bulunmuyor.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

        @empty

            <div class="rounded-xl border border-neutral-800 bg-neutral-900/40 px-6 py-16 text-center">

                <svg class="mx-auto h-12 w-12 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.5"/>
                    <path d="M3 10h18" stroke-width="1.5"/>
                </svg>

                <h3 class="mt-4 font-semibold text-white">
                    Henüz salon bulunmuyor
                </h3>

                <p class="mt-2 text-sm text-neutral-500">
                    Bu sinemaya henüz salon eklenmemiş.
                </p>

            </div>

        @endforelse

    </section>

</div>

@endsection
