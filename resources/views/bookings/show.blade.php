
{{-- Değişkenler: $booking (showtime.movie, showtime.hall.cinema, tickets.seat, tickets.ticketType yüklü) --}}
@extends('layouts.app')

@section('title', 'Biletim - ' . $booking->code)

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">

    <div class="flex items-center justify-between print:hidden">
        <a href="{{ route('bookings.index') }}"
           class="text-sm text-neutral-400 transition hover:text-white">
            ← Rezervasyonlarım
        </a>

        @if($booking->status === 'confirmed')
            <button type="button"
                    onclick="window.print()"
                    class="rounded-lg border border-neutral-700 px-4 py-2 text-sm text-white transition hover:border-neutral-500">
                Yazdır
            </button>
        @endif
    </div>

    <div class="mt-4 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-white">
                {{ $booking->showtime->movie->title }}
            </h1>

            <p class="mt-1 text-sm text-neutral-500">
                Rezervasyon kodu:
                <span class="font-medium tracking-wider text-neutral-300">
                    {{ $booking->code }}
                </span>
            </p>
        </div>
@if ($booking->expires_at->isFuture())
       <x-status-badge :status="$booking->status" />
@endif

    </div>

    {{-- Ödeme bekleniyor --}}
    @if($booking->status === 'pending' && $booking->expires_at && $booking->expires_at->isFuture())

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

                    <p class="text-xs uppercase tracking-widest text-red-500">
                        Reel Sinema
                    </p>

                    <h2 class="mt-1 text-xl font-semibold text-white">
                        {{ $booking->showtime->movie->title }}
                    </h2>

                    <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">

                        <div>
                            <dt class="text-neutral-500">Sinema</dt>
                            <dd class="text-white">
                                {{ $booking->showtime->hall->cinema->name }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-neutral-500">Salon</dt>
                            <dd class="text-white">
                                {{ $booking->showtime->hall->name }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-neutral-500">Tarih</dt>
                            <dd class="text-white">
                                {{ $booking->showtime->starts_at->translatedFormat('d F Y') }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-neutral-500">Saat</dt>
                            <dd class="text-white">
                                {{ $booking->showtime->starts_at->format('H:i') }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-neutral-500">Koltuk</dt>
                            <dd class="text-lg font-bold text-white">
                                {{ $ticket->seat->row }}{{ $ticket->seat->number }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-neutral-500">Bilet Türü</dt>
                            <dd class="text-white">
                                {{ $ticket->ticketType->name }}
                            </dd>
                        </div>

                    </dl>
                </div>

                <div class="border-t-2 border-dashed border-neutral-700 md:border-l-2 md:border-t-0"></div>

                <div class="flex flex-col items-center justify-center gap-2 p-6 md:w-52">

                    <div class="flex h-32 w-32 items-center justify-center break-all rounded-lg bg-white p-2 text-center text-[10px] text-neutral-700">
                        {{ $ticket->qr_code ?? $booking->code . '-' . $ticket->id }}
                    </div>

                    <p class="text-xs text-neutral-500">
                        Girişte bu kodu okutun
                    </p>

                    @if($ticket->used_at)
                        <span class="rounded-full bg-neutral-700 px-2 py-0.5 text-xs text-neutral-300">
                            Kullanıldı
                        </span>
                    @endif

                </div>

            </div>

        @endforeach

    </div>

    {{-- Toplam --}}
    <div class="mt-6 flex items-center justify-between rounded-xl border border-neutral-800 bg-neutral-900 px-5 py-4">

        <span class="text-neutral-400">Toplam</span>

        <span class="text-xl font-bold text-white">
            {{ number_format($booking->tickets->sum('price'), 2, ',', '.') }} ₺
        </span>

    </div>

    {{-- Rezervasyon işlemleri --}}
    @if($booking->status === 'pending' && $booking->expires_at->isFuture() )

        <div class="mt-6 flex flex-col gap-3 sm:flex-row print:hidden">

            <a href="{{ route('bookings.show', $booking) }}"
               class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-semibold text-white transition hover:border-neutral-500 hover:bg-neutral-800">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m16.862 4.487 1.687-1.687a2.12 2.12 0 0 1 3 3l-9.5 9.5a4 4 0 0 1-1.69 1.06l-3.1.9.9-3.1a4 4 0 0 1 1.06-1.69l7.643-7.983Z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 7.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h11" />
                </svg>

                Rezervasyonu Düzenle
            </a>

            {{-- İptal Et --}}
            <form action="{{ route('bookings.destroy', $booking) }}"
                  method="POST"
                  class="flex-1"
                  onsubmit="return confirm('Bu rezervasyonu iptal etmek istediğinize emin misiniz?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-900/60 bg-red-950/30 px-5 py-3 text-sm font-semibold text-red-400 transition hover:border-red-600 hover:bg-red-950/60">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 7h12m-10 0V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m-9 0 1 13h8l1-13M10 11v5m4-5v5" />
                    </svg>

                    Rezervasyonu İptal Et

                </button>

            </form>

        </div>

    @endif

</div>
@endsection
