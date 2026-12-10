@extends('layouts.app')

@section('title', 'Ödeme - Reel Sinema')

@section('content')
@php
    $movie = $booking->showtime->movie;
    $money = fn ($v) => number_format((float) $v, 2, ',', '.') . ' ₺';
    $payable = $booking->status === 'pending' && $booking->expires_at?->isFuture();
    $input = 'mt-2 w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-3 text-white outline-none focus:border-red-600';

    $rate = fn ($t) => min(100, max(0, (float) ($t->ticketType->discount_rate ?? 0)));
    $final = fn ($t) => round($t->price * (100 - $rate($t)) / 100, 2);
    $total = max(0, $booking->tickets->sum($final) - (float) $booking->discount_amount);
@endphp

<div class="mx-auto max-w-5xl px-4 py-10">
    <a href="{{ route('bookings.index') }}" class="text-sm text-neutral-400 hover:text-white">← Biletlerim</a>
    <h1 class="mt-3 text-3xl font-bold text-white">Ödeme</h1>

    @foreach(['success' => 'text-green-400', 'error' => 'text-red-400'] as $key => $color)
        @if(session($key))
            <p class="mt-4 {{ $color }}">{{ session($key) }}</p>
        @endif

    @endforeach

    <p class="mt-2 text-sm text-amber-400">
        @if($payable)
            Koltuklarınız {{ $booking->expires_at->format('H:i') }} saatine kadar ayrıldı.
        @else
            Bu rezervasyon için ödeme yapılamaz.
            @if(config('app.debug'))
                (durum: {{ $booking->status }}, bitiş: {{ $booking->expires_at }}, şimdi: {{ now() }})
            @endif
        @endif
    </p>

    <div class="mt-8 grid items-start gap-8 lg:grid-cols-[1fr_420px]">

        {{-- Kart formu --}}
        <form method="POST" action="{{ route('bookings.pay', $booking) }}"
              class="rounded-2xl border border-neutral-800 bg-neutral-900 p-6">
            @csrf
            <h2 class="text-lg font-semibold text-white">Kart Bilgileri</h2>
            <p class="mt-1 text-sm text-neutral-400">Bu bir ödeme simülasyonudur. Gerçek tahsilat yapılmaz.</p>

            {{-- Inputlarda bilerek name yok: kart bilgisi sunucuya gönderilmez --}}
            <label class="mt-4 block text-sm text-neutral-300">Kart Üzerindeki İsim
                <input type="text" autocomplete="off" required class="{{ $input }}">
            </label>

            <label class="mt-4 block text-sm text-neutral-300">Kart Numarası
                <input type="text" id="card-number" inputmode="numeric" maxlength="19" pattern="\d{4} \d{4} \d{4} \d{4}" title="16 haneli kart numarası" placeholder="0000 0000 0000 0000" required class="{{ $input }}">
            </label>

            <div class="mt-4 grid grid-cols-2 gap-5">
                <label class="block text-sm text-neutral-300">Son Kullanma
                    <input type="text" id="card-expiry" inputmode="numeric" maxlength="5" pattern="(0[1-9]|1[0-2])/\d{2}" title="AA/YY, örnek: 08/28" placeholder="AA/YY" required class="{{ $input }}">
                </label>
                <label class="block text-sm text-neutral-300">CVV
                    <input type="password" id="card-cvv" inputmode="numeric" maxlength="3" pattern="\d{3}" title="3 haneli CVV" placeholder="•••" required class="{{ $input }}">
                </label>
            </div>
<input type="hidden" name="payment_method" value="card">
            <button type="submit" @disabled(!$payable)
                    class="mt-6 w-full rounded-lg bg-red-600 py-3 font-semibold text-white hover:bg-red-500 disabled:cursor-not-allowed disabled:opacity-40">
                {{ $money($total) }} Öde
            </button>
        </form>

        {{-- Özet --}}
        <aside class="rounded-2xl border border-neutral-800 bg-neutral-900 p-6">
            <div class="flex gap-4">
                <div class="h-28 w-20 shrink-0 overflow-hidden rounded-lg bg-neutral-800">
                    @if($movie->poster)
                        <img src="{{ asset('storage/' . $movie->poster) }}" alt="" class="h-full w-full object-cover">
                    @endif
                </div>
                <div class="text-sm text-neutral-400">
                    <h2 class="text-base font-semibold text-white">{{ $movie->title }}</h2>
                    <p class="mt-2">{{ $booking->showtime->hall->cinema->name }}</p>
                    <p>{{ $booking->showtime->hall->name }} · {{ $booking->showtime->format }}</p>
                    <p>{{ $booking->showtime->starts_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
            </div>

            <ul class="mt-6 divide-y divide-neutral-800 border-y border-neutral-800">
                @foreach($booking->tickets as $ticket)
                    <li class="flex items-start justify-between py-3">
                        <div>
                            <p class="text-white">Koltuk {{ $ticket->seat->row }}{{ $ticket->seat->number }}</p>
                            <p class="text-sm text-neutral-500">
                                {{ $ticket->ticketType->name }}
                                @if($rate($ticket) > 0)
                                    <span class="text-green-400">%{{ $rate($ticket) }} indirim</span>
                                @endif
                            </p>
                        </div>
                        <div class="text-right">
                            @if($rate($ticket) > 0)
                                <p class="text-sm text-neutral-500 line-through">{{ $money($ticket->price) }}</p>
                            @endif
                            <p class="font-semibold text-white">{{ $money($final($ticket)) }}</p>
                            @if($payable)
                                <form method="POST" action="{{ route('bookings.tickets.destroy', [$booking, $ticket]) }}"
                                      onsubmit="return confirm('Bu koltuk kaldırılsın mı?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-xs text-neutral-400 hover:text-red-400">Kaldır</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            @if($booking->discount_amount > 0)
                <div class="mt-4 flex justify-between text-sm text-green-400">
                    <span>Kupon indirimi</span>
                    <span>-{{ $money($booking->discount_amount) }}</span>
                </div>
            @endif

            <div class="mt-4 flex items-center justify-between">
                <span class="text-neutral-400">Toplam</span>
                <span class="text-2xl font-bold text-white">{{ $money($total) }}</span>
            </div>

            @if($payable)
                <form method="POST" action="{{ route('bookings.coupon', $booking) }}" class="mt-5 flex gap-2">
                    @csrf
                    <input type="text" name="coupon_code" placeholder="İndirim kodu" required
                           class="min-w-0 flex-1 rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2 uppercase text-white outline-none focus:border-red-600">
                    <button class="rounded-lg border border-neutral-700 px-5 py-2 text-white hover:border-neutral-500">Uygula</button>
                </form>
                @error('coupon_code')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            @endif
        </aside>
    </div>
</div>

<script>
(function () {
    function format(id, fn) {
        const el = document.getElementById(id);
        el.addEventListener('input', () => {
            el.value = fn(el.value.replace(/\D/g, ''));
        });
    }

    format('card-number', d => d.slice(0, 16).replace(/(\d{4})(?=\d)/g, '$1 '));
    format('card-expiry', d => d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2, 4) : d);
    format('card-cvv', d => d.slice(0, 3));

    // Geçmiş tarihli kartı reddet
    const expiry = document.getElementById('card-expiry');
    expiry.addEventListener('input', () => {
        const [m, y] = expiry.value.split('/');
        const past = y?.length === 2 && new Date(2000 + Number(y), Number(m), 1) <= new Date();
        expiry.setCustomValidity(past ? 'Kartın süresi dolmuş' : '');
    });
})();
</script>
@endsection
