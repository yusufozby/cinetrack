
    {{-- Değişkenler: $upcoming, $past --}}
    @extends('layouts.app')

    @section('title', 'Rezervasyonlarım - Reel Sinema')

    @section('content')

    <div class="mx-auto max-w-4xl px-4 py-10">

        <h1 class="text-3xl font-bold tracking-tight text-white">
            Rezervasyonlarım
        </h1>

        {{-- Sekmeler --}}
        <div class="mt-6 flex gap-2">

            <button type="button"
                    data-tab-target="upcoming"
                    aria-selected="true"
                    class="rounded-full bg-red-600 px-4 py-2 text-sm text-white transition">
                Yaklaşan ({{ $upcoming->count() }})
            </button>

            <button type="button"
                    data-tab-target="past"
                    aria-selected="false"
                    class="rounded-full border border-neutral-700 px-4 py-2 text-sm text-neutral-300 transition hover:border-neutral-500">
                Geçmiş ({{ $past->count() }})
            </button>

        </div>

        {{-- Rezervasyon listeleri --}}
        @foreach(['upcoming' => $upcoming, 'past' => $past] as $key => $bookings)

            <div data-tab-panel="{{ $key }}"
                class="mt-6 space-y-4"
                @if($key === 'past') hidden @endif>

                @forelse($bookings as $booking)

                    {{-- Rezervasyon kartı --}}
                    <a href="{{ route('bookings.show', $booking) }}"
                    class="flex gap-4 rounded-2xl border border-neutral-800 bg-neutral-900 p-4 transition hover:border-neutral-600 {{ $key === 'past' ? 'opacity-70' : '' }}">

                        {{-- Film posteri --}}
                        <div class="h-28 w-20 shrink-0 overflow-hidden rounded-lg bg-neutral-800">

                            @if($booking->showtime->movie->poster)
                                <img src="{{ $booking->showtime->movie->poster }}"
                                    alt="{{ $booking->showtime->movie->title }}"
                                    class="h-full w-full object-cover">
                            @endif

                        </div>

                        {{-- Rezervasyon bilgileri --}}
                        <div class="min-w-0 flex-1">

                            <div class="flex items-start justify-between gap-3">

                                <h2 class="truncate font-semibold text-white">
                                    {{ $booking->showtime->movie->title }}
                                </h2>

                                {{-- Durum sadece yaklaşan rezervasyonlarda --}}
                                @if($key === 'upcoming')
                                    <x-status-badge :status="$booking->status" />
                                @endif

                            </div>

                            <p class="mt-1 text-sm text-neutral-400">
                                {{ $booking->showtime->hall->cinema->name }}
                                ·
                                {{ $booking->showtime->hall->name }}
                            </p>

                            <p class="text-sm text-neutral-400">
                                {{ $booking->showtime->starts_at->translatedFormat('d F Y, l · H:i') }}
                            </p>

                            <p class="mt-2 text-sm text-neutral-300">
                                Koltuk:
                                {{ $booking->tickets->map(fn ($t) => $t->seat->row . $t->seat->number)->join(', ') }}
                            </p>

                            <p class="mt-1 text-xs text-neutral-500">
                                Kod: {{ $booking->code }}
                            </p>

                        </div>

                    </a>

                    {{-- İşlemler sadece geçerli, yaklaşan rezervasyonlarda --}}
                    @if(
                        $key === 'upcoming' &&
                        $booking->status === 'pending' &&
                        $booking->expires_at &&
                        $booking->expires_at->isFuture()
                    )

                        <div class="flex flex-wrap items-center gap-3">

                            {{-- Ödeme --}}
                            <a href="{{ route('bookings.checkout', $booking) }}"
                            class="flex-1 rounded-lg bg-red-600 px-5 py-4 text-center font-semibold text-white transition hover:bg-red-500">
                                Ödemeye Geç
                            </a>

                            {{-- Düzenle --}}
                            <a href="{{ route('showtimes.seats.edit', $booking) }}"
                            class="rounded-lg border border-neutral-700 px-6 py-4 font-medium text-neutral-300 transition hover:border-white hover:bg-neutral-800 hover:text-white">

                                <span class="flex items-center gap-2">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    Düzenle
                                </span>

                            </a>

                            {{-- İptal --}}
                            <form action="{{ route('bookings.destroy', $booking) }}"
                                method="POST"
                                onsubmit="return confirm('Bu rezervasyonu kaldırmak istediğinize emin misiniz?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="rounded-lg border border-red-900/50 px-6 py-4 font-medium text-red-400 transition hover:border-red-600 hover:bg-red-600/10 hover:text-red-300">
                                    Kaldır
                                </button>

                            </form>

                        </div>

                    @endif

                @empty

                    {{-- Boş liste --}}
                    <div class="rounded-2xl border border-dashed border-neutral-800 p-12 text-center">

                        <p class="text-neutral-400">
                            {{ $key === 'upcoming' ? 'Yaklaşan biletiniz yok.' : 'Geçmiş biletiniz bulunmuyor.' }}
                        </p>

                        @if($key === 'upcoming')

                            <a href="{{ route('movies.index') }}"
                            class="mt-4 inline-block rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-red-500">
                                Filmlere göz at
                            </a>

                        @endif

                    </div>

                @endforelse

            </div>

        @endforeach

    </div>

    @endsection

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const tabButtons = document.querySelectorAll('[data-tab-target]');
        const tabPanels = document.querySelectorAll('[data-tab-panel]');

        tabButtons.forEach(button => {

            button.addEventListener('click', function () {

                const selectedTab = this.dataset.tabTarget;

                // Sekme butonlarını güncelle
                tabButtons.forEach(tab => {

                    const isActive = tab.dataset.tabTarget === selectedTab;

                    tab.classList.toggle('bg-red-600', isActive);
                    tab.classList.toggle('text-white', isActive);

                    tab.classList.toggle('border', !isActive);
                    tab.classList.toggle('border-neutral-700', !isActive);
                    tab.classList.toggle('text-neutral-300', !isActive);

                    tab.setAttribute('aria-selected', isActive);

                });

                // İçerikleri güncelle
                tabPanels.forEach(panel => {

                    panel.hidden = panel.dataset.tabPanel !== selectedTab;

                });

            });

        });

    });
    </script>
    @endpush
