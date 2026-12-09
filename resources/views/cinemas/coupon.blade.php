
{{-- Değişkenler:
    $booking
    $booking->showtime->movie
    $booking->showtime->hall->cinema
    $booking->tickets
    $booking->tickets->seat
    $booking->tickets->ticketType
--}}

@extends('layouts.app')

@section('title', 'Ödeme - Reel Sinema')

@section('content')

<div
    class="mx-auto max-w-7xl px-4 py-10"
    x-data="countdown('{{ $booking->expires_at?->toIso8601String() }}')"
>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Ödeme</h1>
        <p class="mt-2 text-gray-500">
            Rezervasyonunuzu tamamlamak için ödeme bilgilerinizi kontrol edin.
        </p>
    </div>

    {{-- Rezervasyon süresi --}}
    <div class="mb-8 rounded-xl border border-red-200 bg-red-50 p-5">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h3 class="font-semibold text-red-800">
                    Rezervasyon süreniz
                </h3>
                <p class="mt-1 text-sm text-red-600">
                    Süre dolmadan işleminizi tamamlamanız gerekiyor.
                </p>
            </div>

            <div
                class="text-2xl font-bold tabular-nums text-red-700"
                x-text="formattedTime"
            ></div>
        </div>

        <template x-if="expired">
            <p class="mt-3 text-sm font-semibold text-red-700">
                Rezervasyon süreniz doldu.
            </p>
        </template>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

        {{-- Sol taraf: Ödeme ve kupon --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Ödeme bilgileri --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="mb-6 text-xl font-bold text-gray-900">
                    Ödeme Bilgileri
                </h2>

                <form
                    action="{{ route('bookings.pay', $booking) }}"
                    method="POST"
                    class="space-y-5"
                >
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Kart Üzerindeki İsim
                        </label>

                        <input
                            type="text"
                            name="card_holder"
                            placeholder="Ad Soyad"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Kart Numarası
                        </label>

                        <input
                            type="text"
                            name="card_number"
                            placeholder="0000 0000 0000 0000"
                            required
                            maxlength="19"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                        >
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Son Kullanma Tarihi
                            </label>

                            <input
                                type="text"
                                name="expiry_date"
                                placeholder="AA/YY"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                CVV
                            </label>

                            <input
                                type="password"
                                name="cvv"
                                placeholder="123"
                                required
                                maxlength="4"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        :disabled="expired"
                        class="w-full rounded-lg bg-red-600 px-6 py-3 font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                    >
                        Ödemeyi Tamamla
                    </button>
                </form>
            </div>

            {{-- Kupon alanı --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-xl font-bold text-gray-900">
                    İndirim Kuponu
                </h2>

                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if ($booking->coupon_id)
                    <div class="flex items-center justify-between rounded-lg bg-green-50 p-4">
                        <div>
                            <p class="font-semibold text-green-700">
                                Kupon uygulandı
                            </p>
                            <p class="mt-1 text-sm text-green-600">
                                {{ $booking->coupon->code ?? 'İndirim kuponu' }}
                            </p>
                        </div>

                        <span class="font-bold text-green-700">
                            -{{ number_format($booking->discount_amount, 2, ',', '.') }} ₺
                        </span>
                    </div>
                @else
                    <form action="{{ route('bookings.coupon', $booking) }}"
                        method="POST"
                        class="flex flex-col gap-3 sm:flex-row"
                    >
                        @csrf

                        <input
                            type="text"
                            name="coupon_code"
                            value="{{ old('coupon_code') }}"
                            placeholder="Kupon kodunuzu girin"
                            required
                            class="min-w-0 flex-1 rounded-lg border border-gray-300 px-4 py-3 uppercase outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                        >

                        <button
                            type="submit"
                            class="rounded-lg bg-gray-900 px-6 py-3 font-semibold text-white transition hover:bg-gray-700"
                        >
                            Kuponu Uygula
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Sağ taraf: Sipariş özeti --}}
        <div>
            <div class="sticky top-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                <h2 class="mb-6 text-xl font-bold text-gray-900">
                    Sipariş Özeti
                </h2>

                {{-- Film bilgileri --}}
                <div class="mb-6 flex gap-4">
                    @if ($booking->showtime->movie->poster)
                        <img
                            src="{{ asset('storage/' . $booking->showtime->movie->poster) }}"
                            alt="{{ $booking->showtime->movie->title }}"
                            class="h-28 w-20 rounded-lg object-cover"
                        >
                    @endif

                    <div class="min-w-0">
                        <h3 class="font-bold text-gray-900">
                            {{ $booking->showtime->movie->title }}
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            {{ $booking->showtime->hall->cinema->name }}
                        </p>

                        <p class="text-sm text-gray-500">
                            {{ $booking->showtime->hall->name }}
                        </p>

                        <p class="mt-2 text-sm font-medium text-gray-700">
                            {{ $booking->showtime->starts_at->format('d.m.Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="border-t border-gray-200 py-5">
                    <h3 class="mb-4 font-semibold text-gray-900">
                        Biletler
                    </h3>

                    <div class="space-y-3">
                        @foreach ($booking->tickets as $ticket)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ $ticket->seat->row }}{{ $ticket->seat->number }}
                                    </p>

                                    <p class="text-gray-500">
                                        {{ $ticket->ticketType->name }}
                                    </p>
                                </div>

                                <span class="font-medium text-gray-800">
                                    {{ number_format($ticket->price, 2, ',', '.') }} ₺
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Fiyat bilgileri --}}
                @php
                    $subtotal = $booking->tickets->sum('price');
                    $discount = $booking->discount_amount ?? 0;
                @endphp

                <div class="space-y-3 border-t border-gray-200 pt-5">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Ara Toplam</span>
                        <span>
                            {{ number_format($subtotal, 2, ',', '.') }} ₺
                        </span>
                    </div>

                    @if ($discount > 0)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Kupon İndirimi</span>
                            <span>
                                -{{ number_format($discount, 2, ',', '.') }} ₺
                            </span>
                        </div>
                    @endif

                    <div class="flex justify-between border-t border-gray-200 pt-4">
                        <span class="font-bold text-gray-900">
                            Toplam
                        </span>

                        <span class="text-xl font-bold text-red-600">
                            {{ number_format($booking->total_price, 2, ',', '.') }} ₺
                        </span>
                    </div>
                </div>

                <p class="mt-5 text-center text-xs text-gray-400">
                    Rezervasyon No: #{{ $booking->id }}
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function countdown(expiryDate) {
        return {
            remaining: 0,
            expired: false,
            formattedTime: '10:00',
            interval: null,

            init() {
                if (!expiryDate) {
                    this.expired = true;
                    this.formattedTime = '00:00';
                    return;
                }

                this.updateCountdown();

                this.interval = setInterval(() => {
                    this.updateCountdown();
                }, 1000);
            },

            updateCountdown() {
                const expiry = new Date(expiryDate).getTime();
                const now = new Date().getTime();

                this.remaining = Math.max(0, Math.floor((expiry - now) / 1000));

                if (this.remaining <= 0) {
                    this.expired = true;
                    this.formattedTime = '00:00';
                    clearInterval(this.interval);
                    return;
                }

                const minutes = Math.floor(this.remaining / 60);
                const seconds = this.remaining % 60;

                this.formattedTime =
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');
            }
        };
    }
</script>
@endpush
