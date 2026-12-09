
@extends('layouts.app')

@section('title', 'Rezervasyon Oluştur')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">

    <h1 class="text-3xl font-bold text-white">
        Rezervasyon Oluştur
    </h1>

    {{-- Film ve seans bilgileri --}}
    <div class="mt-6 rounded-2xl border border-neutral-800 bg-neutral-900 p-5">

        <h2 class="text-xl font-semibold text-white">
            {{ $showtime->movie->title }}
        </h2>

        <p class="mt-2 text-sm text-neutral-400">
            {{ $showtime->hall->cinema->name }}
            ·
            {{ $showtime->hall->name }}
        </p>

        <p class="text-sm text-neutral-400">
            {{ $showtime->starts_at->translatedFormat('d F Y, H:i') }}
        </p>

    </div>

    <form action="{{ route('bookings.store', $showtime) }}" method="POST"
          class="mt-6 rounded-2xl border border-neutral-800 bg-neutral-900 p-5">

        @csrf

        <input type="hidden" name="showtime_id"
               value="{{ $showtime->id }}">

        <h2 class="text-lg font-semibold text-white">
            Koltuk Seçimi
        </h2>

        @error('seat_ids')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror

        <div class="mt-5 grid grid-cols-4 gap-3 sm:grid-cols-6">

            @forelse($seats as $seat)

                <label class="cursor-pointer">

                    <input
                        type="checkbox"
                        name="seat_ids[]"
                        value="{{ $seat->id }}"
                        class="peer sr-only"
                    >

                    <div class="rounded-lg border border-neutral-700
                                py-3 text-center text-sm text-neutral-300
                                transition
                                peer-checked:border-red-500
                                peer-checked:bg-red-600
                                peer-checked:text-white
                                hover:border-neutral-400">

                        {{ $seat->row }}{{ $seat->number }}

                    </div>

                </label>

            @empty

                <p class="col-span-full text-neutral-400">
                    Boş koltuk bulunmuyor.
                </p>

            @endforelse

        </div>

        @error('seat_ids.*')
            <p class="mt-3 text-sm text-red-500">{{ $message }}</p>
        @enderror

        <button
            type="submit"
            class="mt-8 w-full rounded-lg bg-red-600
                   px-5 py-3 font-semibold text-white
                   transition hover:bg-red-500">

            Rezervasyonu Onayla

        </button>

    </form>

</div>
@endsection
