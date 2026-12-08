{{-- Değişkenler: $booking (showtime.movie, showtime.hall.cinema, tickets.seat, tickets.ticketType yüklü) --}}
@extends('layouts.app')

@section('title', 'Ödeme - Reel Sinema')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10" x-data="countdown('{{ $booking->expires_at->toIso8601String() }}')">

    <h1 class="text-3xl font-bold tracking-tight text-white">Ödeme</h1>

    <div class="mt-4 flex items-center justify-between rounded-xl border px-4 py-3 text-sm"
         :class="left > 0 ? 'border-amber-800 bg-amber-950/50 text-amber-300' : 'border-red-800 bg-red-950/50 text-red-300'">
        <span x-show="left > 0">Koltuklarınız sizin için ayrıldı. Kalan süre:</span>
        <span x-show="left === 0" x-cloak>Süre doldu. Koltuklar serbest bırakıldı, lütfen yeniden seçim yapın.</span>
        <span class="text-lg font-bold tabular-nums" x-text="label"></span>
    </div>

    <div class="mt-8 grid gap-8 md:grid-cols-[1fr_380px]">

        {{-- Ödeme formu --}}
        <form method="POST" action="{{ route('bookings.pay', $booking) }}" class="h-fit rounded-2xl border border-neutral-800 bg-neutral-900 p-6">
            @csrf
            <h2 class="text-lg font-semibold text-white">Kart Bilgileri</h2>
            {{-- ÖNEMLİ: Gerçek sistemde kart bilgisini kendi sunucunuza göndermeyin. iyzico / PayTR / Stripe gibi
                 bir ödeme sağlayıcısının sunduğu form veya SDK ile değiştirin. --}}

            <div class="mt-5 space-y-4">
                <div>
                    <label class="mb-1.5 block text-sm text-neutral-300">Kart Üzerindeki İsim</label>
                    <input type="text" name="card_name" value="{{ old('card_name') }}" autocomplete="cc-name" required
                           class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
                    @error('card_name')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm text-neutral-300">Kart Numarası</label>
                    <input type="text" name="card_number" inputmode="numeric" autocomplete="cc-number" placeholder="0000 0000 0000 0000" required
                           @input="$el.value = $el.value.replace(/\D/g, '').slice(0, 16).replace(/(.{4})/g, '$1 ').trim()"
                           class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
                    @error('card_number')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm text-neutral-300">Son Kullanma</label>
                        <input type="text" name="card_expiry" inputmode="numeric" autocomplete="cc-exp" placeholder="AA/YY" required
                               @input="$el.value = $el.value.replace(/\D/g, '').slice(0, 4).replace(/^(\d{2})(\d)/, '$1/$2')"
                               class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
                        @error('card_expiry')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm text-neutral-300">CVV</label>
                        <input type="password" name="card_cvv" inputmode="numeric" maxlength="4" autocomplete="cc-csc" placeholder="•••" required
                               class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-4 py-2.5 text-white outline-none transition focus:border-red-600 focus:ring-1 focus:ring-red-600">
                        @error('card_cvv')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <button type="submit" :disabled="left === 0"
                    class="mt-6 w-full rounded-lg bg-red-600 py-3 font-medium text-white transition hover:bg-red-500 disabled:cursor-not-allowed disabled:opacity-40">
                {{ number_format($booking->total_price, 2, ',', '.') }} ₺ Öde
            </button>
            <p class="mt-3 text-center text-xs text-neutral-500">Ödemeniz güvenli bağlantı üzerinden alınır.</p>
        </form>

        {{-- Sipariş özeti --}}
        <aside class="h-fit rounded-2xl border border-neutral-800 bg-neutral-900 p-6">
            <div class="flex gap-4">
                <div class="h-24 w-16 shrink-0 overflow-hidden rounded-lg bg-neutral-800">
                    @if($booking->showtime->movie->poster)
                        <img src="{{ asset('storage/'.$booking->showtime->movie->poster) }}" alt="" class="h-full w-full object-cover">
                    @endif
                </div>
                <div>
                    <h2 class="font-semibold text-white">{{ $booking->showtime->movie->title }}</h2>
                    <p class="mt-1 text-sm text-neutral-400">{{ $booking->showtime->hall->cinema->name }}</p>
                    <p class="text-sm text-neutral-400">{{ $booking->showtime->hall->name }} · {{ $booking->showtime->format }}</p>
                    <p class="text-sm text-neutral-400">{{ $booking->showtime->starts_at->translatedFormat('d M Y, H:i') }}</p>
                </div>
            </div>

            <ul class="mt-5 divide-y divide-neutral-800 border-t border-neutral-800 text-sm">
                @foreach($booking->tickets as $ticket)
                    <li class="flex items-center justify-between py-2.5">
                        <span class="text-neutral-300">Koltuk {{ $ticket->seat->row }}{{ $ticket->seat->number }}
                            <span class="text-neutral-500">· {{ $ticket->ticketType->name }}</span></span>
                        <span class="text-white">{{ number_format($ticket->price, 2, ',', '.') }} ₺</span>
                    </li>
                @endforeach
            </ul>

            @if($booking->discount_amount > 0)
                <div class="flex items-center justify-between border-t border-neutral-800 py-2.5 text-sm">
                    <span class="text-green-400">İndirim</span>
                    <span class="text-green-400">-{{ number_format($booking->discount_amount, 2, ',', '.') }} ₺</span>
                </div>
            @endif

            <div class="flex items-center justify-between border-t border-neutral-800 pt-4">
                <span class="text-neutral-400">Toplam</span>
                <span class="text-2xl font-bold text-white">{{ number_format($booking->total_price, 2, ',', '.') }} ₺</span>
            </div>

            @if(! $booking->coupon_id)
                <form method="POST" action="{{ route('bookings.coupon', $booking) }}" class="mt-5 flex gap-2">
                    @csrf
                    <input type="text" name="coupon_code" placeholder="İndirim kodu"
                           class="w-full rounded-lg border border-neutral-700 bg-neutral-800 px-3 py-2 text-sm uppercase text-white placeholder-neutral-500 outline-none focus:border-red-600">
                    <button class="rounded-lg border border-neutral-700 px-4 text-sm text-white transition hover:border-neutral-500">Uygula</button>
                </form>
                @error('coupon_code')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
            @else
                <p class="mt-5 text-sm text-green-400">İndirim kodu uygulandı.</p>
            @endif
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('countdown', (iso) => ({
        left: 0,
        timer: null,
        init() {
            this.tick();
            this.timer = setInterval(() => this.tick(), 1000);
        },
        tick() {
            this.left = Math.max(0, Math.floor((new Date(iso) - Date.now()) / 1000));
            if (this.left === 0) clearInterval(this.timer);
        },
        get label() {
            const m = String(Math.floor(this.left / 60)).padStart(2, '0');
            const s = String(this.left % 60).padStart(2, '0');
            return m + ':' + s;
        },
    }));
});
</script>
@endpush
