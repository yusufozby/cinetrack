{{-- Değişkenler: $booking (showtime.movie, showtime.hall.cinema, tickets.seat yüklü) --}}
@extends('layouts.app')

@section('title', 'Rezervasyon Tamamlandı - Reel Sinema')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-16 text-center">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-500/15">
        <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
    </div>

    <h1 class="mt-6 text-3xl font-bold tracking-tight text-white">Biletleriniz hazır!</h1>
    <p class="mt-2 text-neutral-400">Ödemeniz alındı. İyi seyirler dileriz.</p>

    <div class="mt-8 rounded-2xl border border-neutral-800 bg-neutral-900 p-6 text-left">
        <p class="text-center text-sm text-neutral-500">Rezervasyon Kodu</p>
        <p class="mt-1 text-center text-3xl font-bold tracking-widest text-red-500">{{ $booking->code }}</p>

        <dl class="mt-6 space-y-3 border-t border-neutral-800 pt-5 text-sm">
            <div class="flex justify-between"><dt class="text-neutral-500">Film</dt><dd class="text-white">{{ $booking->showtime->movie->title }}</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Sinema</dt><dd class="text-white">{{ $booking->showtime->hall->cinema->name }}</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Salon</dt><dd class="text-white">{{ $booking->showtime->hall->name }}</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Tarih / Saat</dt><dd class="text-white">{{ $booking->showtime->starts_at->translatedFormat('d F Y, H:i') }}</dd></div>
            <div class="flex justify-between"><dt class="text-neutral-500">Koltuklar</dt>
                <dd class="text-white">{{ $booking->tickets->map(fn ($t) => $t->seat->row . $t->seat->number)->join(', ') }}</dd></div>
            <div class="flex justify-between border-t border-neutral-800 pt-3"><dt class="text-neutral-400">Ödenen Tutar</dt>
                <dd class="text-lg font-bold text-white">{{ number_format($booking->total_price, 2, ',', '.') }} ₺</dd></div>
        </dl>
    </div>

    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
        <a href="{{ route('bookings.show', $booking) }}" class="rounded-lg bg-red-600 px-6 py-3 font-medium text-white transition hover:bg-red-500">Biletleri Görüntüle</a>
        <a href="{{ route('movies.index') }}" class="rounded-lg border border-neutral-700 px-6 py-3 font-medium text-white transition hover:border-neutral-500">Ana Sayfa</a>
    </div>
</div>
@endsection
