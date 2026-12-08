
@extends('layouts.app')

@section('title', 'Koltuk Seçimi - ' . $showtime->movie->title)

@section('content')

<div class="mx-auto max-w-7xl px-4 py-10"
     id="seat-picker"
     data-price="{{ $showtime->price }}"
     data-max="8">

    <script type="application/json" id="ticket-types-data">{!! $ticketTypesJson !!}</script>

    <a href="{{ route('movies.show', $showtime->movie) }}"
       class="text-sm text-neutral-400 transition hover:text-white">
        ← Film detayına dön
    </a>

    <h1 class="mt-3 text-3xl font-bold tracking-tight text-white">
        {{ $showtime->movie->title }}
    </h1>

    <p class="mt-1 text-neutral-400">
        {{ $showtime->hall->cinema->name }}
        · {{ $showtime->hall->name }}
        · {{ $showtime->starts_at->translatedFormat('d F Y, l') }}
        · {{ $showtime->starts_at->format('H:i') }}
        · {{ $showtime->format }}
    </p>

    <form method="POST"
          action="{{ route('bookings.store',$showtime)}}"
          class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">

        @csrf

        {{-- Koltuk haritası --}}
        <div class="rounded-2xl border border-neutral-800 bg-neutral-900 p-6">

            <div class="mx-auto mb-2 h-2 w-2/3 rounded-full bg-gradient-to-r from-transparent via-neutral-500 to-transparent"></div>

            <p class="mb-8 text-center text-xs tracking-[0.3em] text-neutral-500">
                PERDE
            </p>

            <div class="overflow-x-auto pb-2">
                <div class="mx-auto w-max space-y-2">

                    @foreach($seats->groupBy('row')->sortKeys() as $row => $rowSeats)

                        <div class="flex items-center justify-center gap-2">

                            <span class="w-6 text-center text-sm text-neutral-500">
                                {{ $row }}
                            </span>

                            @foreach($rowSeats->sortBy('number') as $seat)

                                @php
                                    $label = $seat->row . $seat->number;

                                    $taken = in_array($seat->id, $takenSeatIds);

                                    $idle = match ($seat->type) {
                                        'vip' => 'bg-amber-900/60 text-amber-200 hover:bg-amber-700',
                                        'disabled' => 'bg-sky-900/60 text-sky-200 hover:bg-sky-700',
                                        default => 'bg-neutral-700 text-white hover:bg-red-600',
                                    };
                                @endphp

                                @if($taken)

                                    <button type="button"
                                            disabled
                                            title="{{ $label }} (dolu)"
                                            class="h-9 w-9 cursor-not-allowed rounded-t-xl bg-neutral-800 text-xs text-neutral-600">
                                        ✕
                                    </button>

                                @else

                                    <button type="button"
                                            data-seat-id="{{ $seat->id }}"
                                            data-seat-label="{{ $label }}"
                                            data-idle-class="{{ $idle }}"
                                            class="seat-button h-9 w-9 cursor-pointer rounded-t-xl text-xs font-medium transition {{ $idle }}">
                                        {{ $seat->number }}
                                    </button>

                                @endif

                            @endforeach

                            <span class="w-6 text-center text-sm text-neutral-500">
                                {{ $row }}
                            </span>

                        </div>

                    @endforeach

                </div>
            </div>

            {{-- Koltuk açıklamaları --}}
            <div class="mt-8 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm text-neutral-400">

                <span class="flex items-center gap-2">
                    <i class="h-4 w-4 rounded-t bg-neutral-700"></i>
                    Boş
                </span>

                <span class="flex items-center gap-2">
                    <i class="h-4 w-4 rounded-t bg-red-600"></i>
                    Seçili
                </span>

                <span class="flex items-center gap-2">
                    <i class="h-4 w-4 rounded-t bg-neutral-800"></i>
                    Dolu
                </span>

                <span class="flex items-center gap-2">
                    <i class="h-4 w-4 rounded-t bg-amber-900/60"></i>
                    VIP
                </span>

                <span class="flex items-center gap-2">
                    <i class="h-4 w-4 rounded-t bg-sky-900/60"></i>
                    Engelli
                </span>

            </div>

        </div>

        {{-- Seçim özeti --}}
        <aside class="h-fit rounded-2xl border border-neutral-800 bg-neutral-900 p-6 lg:sticky lg:top-24">

            <h2 class="text-lg font-semibold text-white">
                Seçimleriniz
            </h2>

            <p id="empty-message" class="mt-4 text-sm text-neutral-500">
                Henüz koltuk seçmediniz.
            </p>

            <p id="warning-message" class="mt-3 hidden text-sm text-amber-400"></p>

            <ul id="selected-seats" class="mt-4 space-y-3"></ul>

            @error('seats')
                <p class="mt-3 text-sm text-red-500">
                    {{ $message }}
                </p>
            @enderror

            {{-- Toplam tutar --}}
            <div class="mt-6 flex items-center justify-between border-t border-neutral-800 pt-4">

                <span class="text-neutral-400">
                    Toplam
                </span>

                <span id="total-price" class="text-2xl font-bold text-white">
                    0,00 ₺
                </span>

            </div>

            <button type="submit"
                    id="submit-button"
                    disabled
                    class="mt-5 w-full rounded-lg bg-red-600 py-3 font-medium text-white transition hover:bg-red-500 disabled:cursor-not-allowed disabled:opacity-40">
                Ödemeye Geç
            </button>

            <p class="mt-3 text-center text-xs text-neutral-500">
                En fazla 8 koltuk seçebilirsiniz.
            </p>

        </aside>

    </form>

</div>

{{-- JavaScript --}}
<script>
(function () {

    const container = document.getElementById('seat-picker');

    if (!container) {
        console.error('Seat picker bulunamadı!');
        return;
    }

    const price = Number(container.dataset.price);
    const max = Number(container.dataset.max);

    const typesElement = document.getElementById('ticket-types-data');

    const selectedSeatsElement = document.getElementById('selected-seats');
    const emptyMessage = document.getElementById('empty-message');
    const warningMessage = document.getElementById('warning-message');
    const totalPriceElement = document.getElementById('total-price');
    const submitButton = document.getElementById('submit-button');

    let types = [];

    try {
        types = JSON.parse(typesElement.textContent);

        if (!Array.isArray(types)) {
            throw new Error('Bilet türleri dizi olmalıdır.');
        }

    } catch (error) {
        console.error('JSON hatası:', error);
        return;
    }

    if (!typesElement || !selectedSeatsElement || !emptyMessage ||
        !warningMessage || !totalPriceElement || !submitButton) {
        console.error('Gerekli HTML elemanları bulunamadı!');
        return;
    }

    let selected = [];

    // Para formatı
    function money(value) {

        return value.toLocaleString('tr-TR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' ₺';

    }

    // Koltuk seçilmiş mi?
    function isSelected(id) {

        return selected.some(seat => seat.id === id);

    }

    // İndirim oranı
    function discountOf(typeId) {

        const type = types.find(type => Number(type.id) === Number(typeId));

        return type ? Number(type.discount) : 0;

    }

    // Koltuk fiyatı
    function unit(item) {

        return price * (1 - discountOf(item.typeId) / 100);

    }

    // Toplam fiyat
    function calculateTotal() {

        return selected.reduce((sum, item) => {

            return sum + unit(item);

        }, 0);

    }

    // Koltuk seçme ve seçimi kaldırma
    function toggle(id, label) {

        warningMessage.classList.add('hidden');
        warningMessage.textContent = '';

        if (isSelected(id)) {

            selected = selected.filter(seat => seat.id !== id);

        } else {

            if (selected.length >= max) {

                warningMessage.textContent = 'En fazla ' + max + ' koltuk seçebilirsiniz.';
                warningMessage.classList.remove('hidden');

                return;
            }

            selected.push({
                id: id,
                label: label,
                typeId: Number(types[0].id)
            });

        }

        render();

    }

    // Ekranı güncelle
    function render() {

        selectedSeatsElement.innerHTML = '';

        emptyMessage.classList.toggle('hidden', selected.length > 0);

        submitButton.disabled = selected.length === 0;

        // Koltuk renklerini güncelle
        container.querySelectorAll('.seat-button').forEach(button => {

            const id = Number(button.dataset.seatId);
            const idleClass = button.dataset.idleClass;

            if (isSelected(id)) {

                button.className =
                    'seat-button h-9 w-9 cursor-pointer rounded-t-xl text-xs font-medium transition bg-red-600 text-white';

            } else {

                button.className =
                    'seat-button h-9 w-9 cursor-pointer rounded-t-xl text-xs font-medium transition ' + idleClass;

            }

        });

        // Seçilen koltukları listele
        selected.forEach((item, index) => {

            const li = document.createElement('li');

            li.className = 'rounded-lg bg-neutral-800 p-3';

            const options = types.map(type => {

                return `
                    <option value="${type.id}" ${Number(type.id) === Number(item.typeId) ? 'selected' : ''}>
                        ${type.name}
                    </option>
                `;

            }).join('');

            li.innerHTML = `
                <div class="flex items-center justify-between">

                    <span class="font-medium text-white">
                        Koltuk ${item.label}
                    </span>

                    <button type="button"
                            class="remove-seat text-xs text-neutral-400 hover:text-red-400">
                        Kaldır
                    </button>

                </div>

                <div class="mt-2 flex items-center justify-between gap-3">

                    <select class="ticket-type w-full rounded-md border border-neutral-700 bg-neutral-900 px-2 py-1.5 text-sm text-white outline-none focus:border-red-600">
                        ${options}
                    </select>

                    <span class="whitespace-nowrap text-sm text-neutral-300">
                        ${money(unit(item))}
                    </span>

                </div>

                <input type="hidden"
                       name="seats[${index}][seat_id]"
                       value="${item.id}">

                <input type="hidden"
                       name="seats[${index}][ticket_type_id]"
                       value="${item.typeId}">
            `;

            // Koltuğu kaldır
            li.querySelector('.remove-seat').addEventListener('click', function () {

                toggle(item.id, item.label);

            });

            // Bilet türünü değiştir
            li.querySelector('.ticket-type').addEventListener('change', function (event) {

                item.typeId = Number(event.target.value);

                render();

            });

            selectedSeatsElement.appendChild(li);

        });

        // Toplam fiyat
        totalPriceElement.textContent = money(calculateTotal());

    }

    // Koltuk tıklama olayları
    container.querySelectorAll('.seat-button').forEach(button => {

        button.addEventListener('click', function (event) {

            event.preventDefault();

            const id = Number(this.dataset.seatId);
            const label = this.dataset.seatLabel;

            toggle(id, label);

        });

    });

    console.log('Koltuk seçim sistemi başlatıldı.');
    console.log('Bulunan boş koltuk sayısı:', container.querySelectorAll('.seat-button').length);

})();
</script>

@endsection
