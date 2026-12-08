@extends('layouts.app')

@section('title', 'Reel Sinema - Vizyondaki Filmler')

@section('content')

    {{-- 1) HERO: öne çıkan film --}}
    <section class="relative overflow-hidden border-b border-neutral-800">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(220,38,38,0.2),_transparent_60%)]"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 md:grid-cols-2 md:py-24">
            <div>
                @if($featured)
                    <span class="rounded-full bg-red-600/20 px-3 py-1 text-xs font-medium uppercase tracking-wider text-red-400">
                        Şimdi Vizyonda
                    </span>
                    <h1 class="mt-4 text-4xl font-bold leading-tight tracking-tight text-white md:text-6xl">
                        {{ $featured->title }}
                    </h1>
                    <p class="mt-4 max-w-xl text-neutral-400">
                        {{ \Illuminate\Support\Str::limit($featured->description, 220) }}
                    </p>
                    <div class="mt-3 text-sm text-neutral-500">
                        {{ $featured->duration }} dk
                        @if($featured->age_rating) · {{ $featured->age_rating }} @endif
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#" class="rounded-lg bg-red-600 px-6 py-3 font-medium text-white transition hover:bg-red-500">
                            Bilet Al
                        </a>
                        @if($featured->trailer_url)
                            <a href="{{ $featured->trailer_url }}" target="_blank"
                               class="rounded-lg border border-neutral-700 px-6 py-3 font-medium text-white transition hover:border-neutral-500">
                                Fragman
                            </a>
                        @endif
                    </div>
                @else
                    <h1 class="text-4xl font-bold tracking-tight text-white md:text-6xl">
                        Büyük perdenin keyfini çıkarın
                    </h1>
                    <p class="mt-4 text-neutral-400">Vizyondaki filmler çok yakında burada.</p>
                @endif
            </div>

            @if($featured && $featured->poster)
                <div class="mx-auto w-64 md:w-80">
                    <img src="{{ asset('storage/'.$featured->poster) }}" alt="{{ $featured->title }}"
                         class="aspect-[2/3] w-full rounded-2xl object-cover shadow-2xl shadow-red-900/30">
                </div>
            @endif
        </div>
    </section>

    {{-- 2) VİZYONDAKİLER --}}
    <section id="vizyonda" class="mx-auto max-w-7xl scroll-mt-20 px-4 pt-14">
        <h2 class="mb-6 text-2xl font-bold text-white">Vizyondakiler</h2>

        @if($nowShowing->isNotEmpty())
            <div class="grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-5">
                @foreach($nowShowing as $movie)

                @endforeach
            </div>
        @else
            <p class="text-neutral-500">Şu anda vizyonda film bulunmuyor.</p>
        @endif
    </section>

    {{-- 3) YAKINDA --}}
    <section id="yakinda" class="mx-auto max-w-7xl scroll-mt-20 px-4 pt-14">
        <h2 class="mb-6 text-2xl font-bold text-white">Yakında</h2>

        @if($comingSoon->isNotEmpty())
            <div class="grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-5">
                @foreach($comingSoon as $movie)
                    <x-movie-card :movie="$movie" />
                @endforeach
            </div>
        @else
            <p class="text-neutral-500">Yakında gelecek film bulunmuyor.</p>
        @endif
    </section>

@endsection
