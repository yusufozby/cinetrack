@props(['movie'])

{{-- Film detay sayfasını yaptığınızda href'i route('movies.show', $movie) yapın --}}
<a href="{{ route('movies.show',$movie) }}" class="group block">
    <div class="relative aspect-[2/3] overflow-hidden rounded-xl bg-neutral-800">
        @if($movie->poster)
            <img src="{{$movie->poster }}" alt="{{ $movie->title }}"
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center p-4 text-center text-neutral-500">
                {{ $movie->title }}
            </div>
        @endif

        @if($movie->age_rating)
            <span class="absolute right-2 top-2 rounded bg-black/70 px-2 py-0.5 text-xs font-medium text-white">
                {{ $movie->age_rating }}
            </span>
        @endif
    </div>

    <h3 class="mt-3 truncate font-semibold text-white">{{ $movie->title }}</h3>
    <p class="text-sm text-neutral-400">
        {{ $movie->duration }} dk
        @if($movie->status === 'coming_soon' && $movie->release_date)
            · {{ $movie->release_date->format('d.m.Y') }}
        @endif
    </p>
</a>
