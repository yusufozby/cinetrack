@extends('layouts.app')

@section('title', $movie->title . ' - Reel Sinema')

@section('content')

@php
    $directors = $movie->people->filter(fn ($p) => $p->pivot->role === 'director');
    $cast = $movie->people->filter(fn ($p) => $p->pivot->role === 'actor');
@endphp

{{-- Film Detayları --}}
<section class="relative border-b border-neutral-800">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,_rgba(220,38,38,0.18),_transparent_60%)]"></div>

    <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-12 md:grid-cols-[300px_1fr]">

        {{-- Film Posteri --}}
        <div class="mx-auto w-60 md:w-full">
            <div class="aspect-[2/3] overflow-hidden rounded-2xl bg-neutral-800 shadow-2xl shadow-red-900/20">
                @if($movie->poster)
                    <img src="{{ $movie->poster }}"
                         alt="{{ $movie->title }}"
                         class="h-full w-full object-cover">
                @else
                    <div class="flex h-full items-center justify-center p-6 text-center text-neutral-500">
                        {{ $movie->title }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Film Bilgileri --}}
        <div>
            <div class="flex flex-wrap items-center gap-2">
                @if($movie->genre)
                    <span class="rounded-full border border-neutral-700 px-3 py-1 text-xs text-neutral-300">
                        {{ $movie->genre->name }}
                    </span>
                @endif
            </div>

            <h1 class="mt-4 text-4xl font-bold tracking-tight text-white md:text-5xl">
                {{ $movie->title }}
            </h1>

            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-neutral-400">
                <span>{{ $movie->duration }} dk</span>

                @if($movie->age_rating)
                    <span class="rounded bg-neutral-800 px-2 py-0.5 text-white">
                        {{ $movie->age_rating }}
                    </span>
                @endif

                @if($movie->language)
                    <span>{{ $movie->language }}</span>
                @endif

                @if($movie->release_date)
                    <span>{{ $movie->release_date->translatedFormat('d F Y') }}</span>
                @endif
            </div>

            <p class="mt-6 max-w-2xl leading-relaxed text-neutral-300">
                {{ $movie->description }}
            </p>

            {{-- Yönetmen --}}
            @if($directors->isNotEmpty())
                <p class="mt-6 text-sm text-neutral-500">
                    Yönetmen:
                    <span class="text-neutral-200">
                        {{ $directors->pluck('name')->join(', ') }}
                    </span>
                </p>
            @endif

            <div class="mt-8 flex flex-wrap gap-3">
                @if($byDate->isNotEmpty())
                    <a href="#seanslar"
                       class="rounded-lg bg-red-600 px-6 py-3 font-medium text-white transition hover:bg-red-500">
                        Seans Seç
                    </a>
                @endif

                @if($movie->trailer_url)
                    <a href="{{ $movie->trailer_url }}"
                       target="_blank"
                       rel="noopener"
                       class="rounded-lg border border-neutral-700 px-6 py-3 font-medium text-white transition hover:border-neutral-500">
                        Fragmanı İzle
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>


{{-- Seanslar --}}
<section id="seanslar" class="mx-auto max-w-7xl scroll-mt-20 px-4 pt-12">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-white">Seanslar</h2>
            <p class="mt-1 text-sm text-neutral-500">
                Size uygun seansı seçerek biletinizi alın.
            </p>
        </div>
    </div>

    @if($byDate->isEmpty())

        <div class="mt-6 rounded-2xl border border-dashed border-neutral-800 p-10 text-center text-neutral-400">
            Bu film için şu anda planlanmış seans yok.
        </div>

    @else

        <div x-data="{ day: '{{ $byDate->keys()->first() }}' }" class="mt-6">

            {{-- Tarih Seçimi --}}
            <div class="flex gap-3 overflow-x-auto pb-3">
                @foreach($byDate as $date => $items)
                    @php
                        $d = \Carbon\Carbon::parse($date);
                    @endphp

                    <button
                        type="button"
                        @click="day = '{{ $date }}'"
                        :class="day === '{{ $date }}'
                            ? 'border-red-600 bg-red-600 text-white shadow-lg shadow-red-900/20'
                            : 'border-neutral-800 bg-neutral-900 text-neutral-400 hover:border-neutral-600 hover:text-white'"
                        class="min-w-[85px] shrink-0 rounded-xl border px-4 py-3 text-center transition">

                        <span class="block text-2xl font-bold leading-tight">
                            {{ $d->format('d') }}
                        </span>

                        <span class="mt-1 block text-xs font-medium">
                            {{ $d->translatedFormat('D') }}
                        </span>

                        <span class="mt-1 block text-[10px] opacity-70">
                            {{ $d->translatedFormat('F') }}
                        </span>
                    </button>
                @endforeach
            </div>


            {{-- Seans Listesi --}}
            @foreach($byDate as $date => $items)

                <div
                    x-show="day === '{{ $date }}'"
                    x-cloak
                    class="mt-6 space-y-5">

                    {{-- Sinemalara Göre Gruplama --}}
                    @foreach($items->groupBy(fn ($s) => $s->hall->cinema->name) as $cinemaName => $cinemaShows)

                        <div class="rounded-2xl border border-neutral-800 bg-neutral-900 p-5">

                            {{-- Sinema Bilgileri --}}
                            <div>
                                <h3 class="text-lg font-semibold text-white">
                                    {{ $cinemaName }}
                                </h3>

                                <p class="mt-1 text-sm text-neutral-500">
                                    {{ $cinemaShows->first()->hall->cinema->city }}
                                </p>
                            </div>

                            {{-- Seans Kartları --}}
                            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">

                                @foreach($cinemaShows as $showtime)

                                    <a href="{{ route('showtimes.seats', $showtime) }}"
                                       class="group rounded-xl border border-neutral-700 bg-neutral-950 p-4 transition hover:border-red-600 hover:bg-red-600/5">

                                        <div class="flex items-center justify-between gap-2">

                                            <span class="text-2xl font-bold tracking-tight text-white transition group-hover:text-red-400">
                                                {{ $showtime->starts_at->format('H:i') }}
                                            </span>

                                            <span class="rounded-lg bg-red-600/10 px-2 py-1 text-xs font-semibold text-red-400">
                                                Bilet Al
                                            </span>

                                        </div>

                                        <div class="mt-3 border-t border-neutral-800 pt-3">

                                            <p class="text-sm text-neutral-300">
                                                {{ $showtime->hall->name }} · {{ $showtime->format }}
                                            </p>

                                            @if($showtime->subtitle_lang)
                                                <p class="mt-1 text-xs text-neutral-500">
                                                    Altyazı: {{ strtoupper($showtime->subtitle_lang) }}
                                                </p>
                                            @endif

                                            <p class="mt-3 text-sm font-semibold text-red-400">
                                                {{ number_format($showtime->price, 2, ',', '.') }} ₺
                                            </p>

                                        </div>
                                    </a>

                                @endforeach

                            </div>
                        </div>

                    @endforeach
                </div>

            @endforeach

        </div>

    @endif

</section>


{{-- Oyuncular --}}
@if($cast->isNotEmpty())

    <section class="mx-auto max-w-7xl px-4 pb-14 pt-14">

        <h2 class="text-2xl font-bold text-white">
            Oyuncular
        </h2>

        <div class="mt-6 grid grid-cols-3 gap-6 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8">

            @foreach($cast as $person)

                <div class="text-center">

                    <div class="mx-auto h-20 w-20 overflow-hidden rounded-full bg-neutral-800">

                        @if($person->photo)
                            <img src="{{ asset('storage/'.$person->photo) }}"
                                 alt="{{ $person->name }}"
                                 class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-xl font-semibold text-neutral-500">
                                {{ mb_substr($person->name, 0, 1) }}
                            </div>
                        @endif

                    </div>

                    <p class="mt-2 text-sm font-medium text-white">
                        {{ $person->name }}
                    </p>

                    @if($person->pivot->character_name)
                        <p class="text-xs text-neutral-500">
                            {{ $person->pivot->character_name }}
                        </p>
                    @endif

                </div>

            @endforeach

        </div>
    </section>

@endif

@endsection
