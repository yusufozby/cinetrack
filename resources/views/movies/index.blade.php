{{-- Değişkenler: $movies (paginate edilmiş), $genres (Genre koleksiyonu) --}}
@extends('layouts.app')

@section('title', 'Filmler - Reel Sinema')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
    <h1 class="text-3xl font-bold tracking-tight text-white">Filmler</h1>

    {{-- Durum sekmeleri --}}
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach(['' => 'Tümü', 'active' => 'Vizyondakiler', 'inactive' => 'Yakında'] as $value => $label)
            <a
            href="{{ route('home', array_merge(request()->except('page'), ['status' => $value])) }}"
               class="rounded-full px-4 py-2 text-sm transition {{ (string) request('status', '') === (string) $value ? 'bg-red-600 text-white' : 'border border-neutral-700 text-neutral-300 hover:border-neutral-500' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Arama ve tür filtresi --}}
    <form method="GET"  class="mt-4 flex flex-col gap-3 sm:flex-row">
        <input type="hidden" name="status" value="{{ request('status') }}">

        <input type="search" name="q" value="{{ request('q') }}" placeholder="Film ara..."
               class="w-full rounded-lg border border-neutral-700 bg-neutral-900 px-4 py-2.5 text-white placeholder-neutral-500 outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600 sm:max-w-sm">

        <select name="genre"
                class="rounded-lg border border-neutral-700 bg-neutral-900 px-4 py-2.5 text-white outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
            <option value="">Tüm türler</option>
            @foreach($genres as $genre)
                <option value="{{ $genre->slug }}" @selected(request('genre') === $genre->slug)>{{ $genre->name }}</option>
            @endforeach
        </select>

        <button class="rounded-lg bg-red-600 px-6 py-2.5 font-medium text-white transition hover:bg-red-500">Filtrele</button>
    </form>

    {{-- Film ızgarası --}}
    @if($movies->count())
        <div class="mt-8 grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-5">
            @foreach($movies as $movie)
                <x-movie-card :movie="$movie" />
            @endforeach
        </div>

    <div class="mt-10">
    {{ $movies->links() }}
</div>
    @else
        <div class="mt-16 rounded-2xl border border-dashed border-neutral-800 p-12 text-center">
            <p class="text-neutral-400">Aramanıza uygun film bulunamadı.</p>
            <a  class="mt-4 inline-block text-sm font-medium text-red-500 hover:text-red-400">Filtreleri temizle</a>
        </div>
    @endif
</div>
@endsection
