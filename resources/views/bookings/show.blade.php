{{-- Değişkenler: $booking (showtime.movie, showtime.hall.cinema, tickets.seat, tickets.ticketType yüklü) --}}
@extends('layouts.app')

@section('title', 'Biletim - ' . $booking->code)

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">
    <div class="flex items-center justify-between print:hidden">
        <a href="{{ route('bookings.index') }}" class="text-sm text-neutral-400 transition hover:text-white">← Rezervasyonlarım</a>
        @if($booking->status === 'confirmed')
            <button type="button" onclick="window.print()" class="rounded-lg border border-neutral-700 px-4 py-2 text-sm text-white transition hover:border-neutral-500">Yazdır</button>
        @endif
    </div>

    <div class="mt-4 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-white">{{ $booking->showtime->movie->title }}</h1>
            <p class="mt-1 text-sm text-neutral-500">Rezervasyon kodu: <span class="font-medium tracking-wider text-neutral-300">{{ $booking->code }}</span></p>
        </div>
        <x-status-badge :status="$booking->status" />
    </div>

@if($booking->status === 'pending' && $booking->expires_at && $booking->expires_at> now())
    <div class="mt-6 flex flex-col gap-4 rounded-xl border border-amber-800 bg-amber-950/30 p-5 sm:flex-row sm:items-center sm:justify-between print:hidden">
        <div>
            <p class="font-semibold text-amber-300">Ödeme Bekleniyor</p>
            <p class="mt-1 text-sm text-neutral-400">
                Rezervasyonunuzu tamamlamak için ödemenizi gerçekleştirin.
            </p>
        </div>

        <a href="{{ route('bookings.checkout', $booking) }}"
           class="inline-flex shrink-0 items-center justify-center rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-500">
            Ödemeye Geç →
        </a>
    </div>
@endif

    <div class="mt-8 space-y-6">
        @foreach($booking->tickets as $ticket)
            <div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-900 md:flex">
                <div class="flex-1 p-6">
                    <p class="text-xs uppercase tracking-widest text-red-500">Reel Sinema</p>
                    <h2 class="mt-1 text-xl font-semibold text-white">{{ $booking->showtime->movie->title }}</h2>

                    <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-neutral-500">Sinema</dt><dd class="text-white">{{ $booking->showtime->hall->cinema->name }}</dd></div>
                        <div><dt class="text-neutral-500">Salon</dt><dd class="text-white">{{ $booking->showtime->hall->name }}</dd></div>
                        <div><dt class="text-neutral-500">Tarih</dt><dd class="text-white">{{ $booking->showtime->starts_at->translatedFormat('d F Y') }}</dd></div>
                        <div><dt class="text-neutral-500">Saat</dt><dd class="text-white">{{ $booking->showtime->starts_at->format('H:i') }}</dd></div>
                        <div><dt class="text-neutral-500">Koltuk</dt><dd class="text-lg font-bold text-white">{{ $ticket->seat->row }}{{ $ticket->seat->number }}</dd></div>
                        <div><dt class="text-neutral-500">Bilet Türü</dt><dd class="text-white">{{ $ticket->ticketType->name }}</dd></div>
                    </dl>
                </div>

                <div class="border-t-2 border-dashed border-neutral-700 md:border-l-2 md:border-t-0"></div>

                <div class="flex flex-col items-center justify-center gap-2 p-6 md:w-52">
                    <div class="flex h-32 w-32 items-center justify-center break-all rounded-lg bg-white p-2 text-center text-[10px] text-neutral-700">
                        {{-- QR için: composer require simplesoftwareio/simple-qrcode
                            sonra bu satırı şununla değiştirin: {!! QrCode::size(112)->generate($ticket->qr_code) !!} --}}
                        {{ $ticket->qr_code ?? $booking->code . '-' . $ticket->id }}
                    </div>
                    <p class="text-xs text-neutral-500">Girişte bu kodu okutun</p>
                    @if($ticket->used_at)
                        <span class="rounded-full bg-neutral-700 px-2 py-0.5 text-xs text-neutral-300">Kullanıldı</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 flex items-center justify-between rounded-xl border border-neutral-800 bg-neutral-900 px-5 py-4">
        <span class="text-neutral-400">Toplam</span>
        <span class="text-xl font-bold text-white">{{ number_format($booking->tickets->sum('price'), 2, ',', '.') }} ₺</span>
    </div>


</div>
@endsection
