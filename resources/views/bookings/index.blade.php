{{-- Değişkenler: $upcoming, $past (Booking koleksiyonları; showtime.movie, showtime.hall.cinema, tickets.seat yüklü) --}}
@extends('layouts.app')

@section('title', 'Rezervasyonlarım - Reel Sinema')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10" x-data="{ tab: 'upcoming' }">
    <h1 class="text-3xl font-bold tracking-tight text-white">Rezervasyonlarım</h1>

    <div class="mt-6 flex gap-2">
        <button type="button" @click="tab = 'upcoming'"
                :class="tab === 'upcoming' ? 'bg-red-600 text-white' : 'border border-neutral-700 text-neutral-300 hover:border-neutral-500'"
                class="rounded-full px-4 py-2 text-sm transition">Yaklaşan ({{ $upcoming->count() }})</button>
        <button type="button" @click="tab = 'past'"
                :class="tab === 'past' ? 'bg-red-600 text-white' : 'border border-neutral-700 text-neutral-300 hover:border-neutral-500'"
                class="rounded-full px-4 py-2 text-sm transition">Geçmiş ({{ $past->count() }})</button>
    </div>

    @foreach(['upcoming' => $upcoming, 'past' => $past] as $key => $bookings)
        <div x-show="tab === '{{ $key }}'" @if($key !== 'upcoming') x-cloak @endif class="mt-6 space-y-4">
            @forelse($bookings as $booking)
                <a href="{{ route('bookings.show', $booking) }}"
                   class="flex gap-4 rounded-2xl border border-neutral-800 bg-neutral-900 p-4 transition hover:border-neutral-600 {{ $key === 'past' ? 'opacity-70' : '' }}">
                    <div class="h-28 w-20 shrink-0 overflow-hidden rounded-lg bg-neutral-800">
                        @if($booking->showtime->movie->poster)
                            <img src="{{ asset('storage/'.$booking->showtime->movie->poster) }}" alt="" class="h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="truncate font-semibold text-white">{{ $booking->showtime->movie->title }}</h2>
                            <x-status-badge :status="$booking->status" />
                        </div>
                        <p class="mt-1 text-sm text-neutral-400">{{ $booking->showtime->hall->cinema->name }} · {{ $booking->showtime->hall->name }}</p>
                        <p class="text-sm text-neutral-400">{{ $booking->showtime->starts_at->translatedFormat('d F Y, l · H:i') }}</p>
                        <p class="mt-2 text-sm text-neutral-300">
                            Koltuk: {{ $booking->tickets->map(fn ($t) => $t->seat->row . $t->seat->number)->join(', ') }}
                        </p>
                        <p class="mt-1 text-xs text-neutral-500">Kod: {{ $booking->code }}</p>
                    </div>
                </a>
    @if($booking->status === 'pending')
    <div class="flex gap-3">
        @if($booking->expires_at < now())
            <a href="{{ route('bookings.checkout', $booking) }}"
               class="flex-1 rounded-lg bg-red-600 py-3 text-center font-medium text-white hover:bg-red-500">
                Ödemeye Geç
            </a>
        @endif

        <form method="POST" action="{{ route('bookings.destroy', $booking) }}">
            @csrf
            @method('DELETE')
            <button class="rounded-lg border border-neutral-700 px-5 py-3 text-neutral-300 hover:border-red-500">
                Kaldır
            </button>
        </form>
    </div>
@endif
            @empty
                <div class="rounded-2xl border border-dashed border-neutral-800 p-12 text-center">
                    <p class="text-neutral-400">{{ $key === 'upcoming' ? 'Yaklaşan biletiniz yok.' : 'Geçmiş biletiniz bulunmuyor.' }}</p>
                    @if($key === 'upcoming')
                        <a href="{{ route('movies.index') }}" class="mt-4 inline-block rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-red-500">Filmlere göz at</a>
                    @endif
                </div>
            @endforelse
        </div>

    @endforeach
</div>

@endsection
