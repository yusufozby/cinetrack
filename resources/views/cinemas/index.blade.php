
@extends('layouts.app')

@section('title', 'Sinemalar - Reel Sinema')

@section('content')

<div class="mx-auto max-w-7xl px-4 py-12">

    {{-- Başlık --}}
    <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.3em] text-red-500">
                REEL / SİNEMALAR
            </p>

            <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Sinemaları Keşfet
            </h1>

            <p class="mt-3 text-sm text-neutral-400">
                Filmlerini izleyebileceğin sinemaları keşfet.
            </p>
        </div>

        <div class="text-sm text-neutral-400">
            <span class="text-2xl font-bold text-white">
                {{ $cinemas->total() }}
            </span>
            sinema bulundu
        </div>
    </div>

    {{-- Arama ve filtreleme --}}
    <form action="{{ route('cinemas.index') }}" method="GET"
          class="mb-8 grid grid-cols-1 gap-3 rounded-xl border border-neutral-800 bg-neutral-900/50 p-4 sm:grid-cols-[1fr_220px_auto]">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Sinema adı veya adres ara..."
            class="rounded-lg border border-neutral-800 bg-neutral-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-neutral-600 focus:border-red-600"
        >

        <input
            type="text"
            name="city"
            value="{{ request('city') }}"
            placeholder="Şehir ara..."
            class="rounded-lg border border-neutral-800 bg-neutral-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-neutral-600 focus:border-red-600"
        >

        <button type="submit"
                class="rounded-lg bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
            Filtrele
        </button>
    </form>

    {{-- Sinema listesi --}}
    @if($cinemas->isNotEmpty())

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @foreach($cinemas as $cinema)

                <article class="group overflow-hidden rounded-xl border border-neutral-800 bg-neutral-900/40 transition duration-300 hover:-translate-y-1 hover:border-neutral-600">

                    {{-- Görsel alanı --}}
                    <div class="relative flex h-48 items-center justify-center overflow-hidden bg-gradient-to-br from-neutral-800 via-neutral-900 to-neutral-950">

                        <svg class="h-16 w-16 text-neutral-700 transition duration-300 group-hover:scale-110 group-hover:text-red-600/60"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 8h18M5 8V5h14v3M4 8v11h16V8M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01M16 16h.01"/>
                        </svg>

                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950/70 to-transparent"></div>

                        <span class="absolute bottom-4 left-5 rounded-md border border-white/10 bg-black/40 px-3 py-1.5 text-xs text-neutral-300 backdrop-blur">
                            {{ $cinema->city }}
                        </span>

                        <span class="absolute right-4 top-4 rounded-md px-2.5 py-1 text-xs font-medium
                            {{ $cinema->is_active
                                ? 'border border-green-800/50 bg-green-950/70 text-green-400'
                                : 'border border-neutral-700 bg-neutral-900/80 text-neutral-400' }}">

                            {{ $cinema->is_active ? 'Aktif' : 'Pasif' }}
                        </span>
                    </div>

                    {{-- Bilgiler --}}
                    <div class="p-5">

                        <h2 class="text-xl font-bold text-white transition group-hover:text-red-500">
                            {{ $cinema->name }}
                        </h2>

                        {{-- Adres --}}
                        <div class="mt-4 flex items-start gap-3 text-sm text-neutral-400">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-width="1.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z"/>
                                <circle cx="12" cy="9" r="2.2" stroke-width="1.8"/>
                            </svg>

                            <p class="line-clamp-2 leading-relaxed">
                                {{ $cinema->address }}
                            </p>
                        </div>

                        {{-- Telefon --}}
                        @if($cinema->phone)
                            <div class="mt-3 flex items-center gap-3 text-sm text-neutral-400">
                                <svg class="h-5 w-5 shrink-0 text-red-500"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-width="1.8"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M3 5a2 2 0 0 1 2-2h3.3a1 1 0 0 1 1 0.8l1.1 4.4a1 1 0 0 1-.5 1.1l-2.2 1.1a11 11 0 0 0 5.9 5.9l1.1-2.2a1 1 0 0 1 1.1-.5l4.4 1.1a1 1 0 0 1 .8 1V19a2 2 0 0 1-2 2A17 17 0 0 1 3 5Z"/>
                                </svg>

                                {{ $cinema->phone }}
                            </div>
                        @endif

                        <div class="my-5 border-t border-neutral-800"></div>

                        {{-- Alt bilgiler --}}
                        <div class="flex items-center justify-between gap-3">

                            <div class="flex items-center gap-2 text-sm text-neutral-400">
                                <svg class="h-5 w-5 text-red-500"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-width="1.8"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M3 8h18M5 8V5h14v3M4 8v11h16V8"/>
                                </svg>

                                {{ $cinema->halls_count }} Salon
                            </div>

                            <a href="{{ route('cinemas.show', $cinema) }}"
                               class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">

                                İncele

                                <svg class="h-4 w-4 transition group-hover:translate-x-1"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path d="m9 18 6-6-6-6"
                                          stroke-width="2"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                            </a>

                        </div>
                    </div>
                </article>

            @endforeach

        </div>

        {{-- Sayfalama --}}
        <div class="mt-10">
            {{ $cinemas->withQueryString()->links() }}
        </div>

    @else

        {{-- Boş durum --}}
        <div class="rounded-xl border border-neutral-800 bg-neutral-900/40 px-6 py-20 text-center">

            <svg class="mx-auto h-14 w-14 text-neutral-700"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" stroke-width="1.5"/>
                <path d="m16 16 4 4" stroke-width="1.5" stroke-linecap="round"/>
            </svg>

            <h3 class="mt-5 text-xl font-semibold text-white">
                Sinema bulunamadı
            </h3>

            <p class="mt-2 text-sm text-neutral-500">
                Arama kriterlerine uygun bir sinema bulunamadı.
            </p>

            <a href="{{ route('cinemas.index') }}"
               class="mt-6 inline-block rounded-lg bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                Filtreleri Temizle
            </a>

        </div>

    @endif

</div>

@endsection
