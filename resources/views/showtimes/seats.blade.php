
@extends('layouts.app')

@section('title', 'Koltuk Seçimi - ' . $showtime->movie->title)

@section('content')

@php
    $isEditing = isset($booking);
@endphp

<div class="mx-auto max-w-7xl px-4 py-10"
     id="seat-picker"
     data-price="{{ $showtime->price }}"
     data-max="8">

    <script type="application/json" id="ticket-types-data">{!! $ticketTypesJson !!}</script>
    <script type="application/json" id="selected-seats-data">@json($selectedSeats)</script>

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

    <form
        method="POST"
        action="{{ $isEditing
            ? route('bookings.update', $booking)
            : route('bookings.store', $showtime) }}"
        class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]"
    >
        @csrf

        @if($isEditing)
            @method('PUT')
        @endif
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
                                    <button
                                        type="button"
                                        disabled
                                        title="{{ $label }} (dolu)"
                                        class="h-9 w-9 cursor-not-allowed rounded-t-xl bg-neutral-800 text-xs text-neutral-600"
                                    >
                                        ✕
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        data-seat-id="{{ $seat->id }}"
                                        data-seat-label="{{ $label }}"
                                        data-idle-class="{{ $idle }}"
                                        class="seat-button h-9 w-9 cursor-pointer rounded-t-xl text-xs font-medium transition {{ $idle }}"
                                    >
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
        <aside class="h-fit rounded-2xl border border-neutral-800 bg-neutral-900 p-6 lg:sticky lg:top-24">

            <h2 class="text-lg font-semibold text-white">
                Seçimleriniz
            </h2>

            <p id="empty-message" class="mt-4 text-sm text-neutral-500">
                Henüz koltuk seçmediniz.
            </p>

            <p id="warning-message" class="mt-3 hidden text-sm text-amber-400"></p>

            <ul id="selected-seats" class="mt-4 space-y-3"></ul>

            @if($errors->any())
                <p class="mt-3 text-sm text-red-500">
                    {{ $errors->first() }}
                </p>
            @endif

            <div class="mt-6 flex items-center justify-between border-t border-neutral-800 pt-4">
                <span class="text-neutral-400">Toplam</span>

                <span id="total-price" class="text-2xl font-bold text-white">
                    0,00 ₺
                </span>
            </div>

            <button
                type="submit"
                id="submit-button"
                disabled
                class="mt-5 w-full rounded-lg bg-red-600 py-3 font-medium text-white transition hover:bg-red-500 disabled:cursor-not-allowed disabled:opacity-40"
            >
                {{ $isEditing ? 'Değişiklikleri Kaydet' : 'Ödemeye Geç' }}
            </button>

            <p class="mt-3 text-center text-xs text-neutral-500">
                En fazla 8 koltuk seçebilirsiniz.
            </p>

        </aside>

    </form>

</div>
@push('scripts')
<script>
console.log('ewqewq');
(function () {
    const container = document.getElementById('seat-picker');

    if (!container) return;

    const price = Number(container.dataset.price);
    const max = Number(container.dataset.max);

    const types = JSON.parse(
        document.getElementById('ticket-types-data')?.textContent || '[]'
    );

    const initialSeats = JSON.parse(
        document.getElementById('selected-seats-data')?.textContent || '[]'
    );

    const list = document.getElementById('selected-seats');
    const emptyMessage = document.getElementById('empty-message');
    const warningMessage = document.getElementById('warning-message');
    const totalElement = document.getElementById('total-price');
    const submitButton = document.getElementById('submit-button');

    const buttons = container.querySelectorAll('.seat-button');

    const baseClass =
        'seat-button h-9 w-9 cursor-pointer rounded-t-xl text-xs font-medium transition ';

    let selected = initialSeats.map(item => ({
        id: Number(item.id),
        label: item.label,
        typeId: Number(item.typeId)
    }));

    const money = value => value.toLocaleString('tr-TR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + ' ₺';

    const unit = item => {
        const type = types.find(t => Number(t.id) === item.typeId);

        return price * (1 - Number(type?.discount ?? 0) / 100);
    };

    function toggle(id, label) {
        warningMessage.classList.add('hidden');

        if (selected.some(item => item.id === id)) {
            selected = selected.filter(item => item.id !== id);
        } else {
            if (selected.length >= max) {
                warningMessage.textContent =
                    'En fazla ' + max + ' koltuk seçebilirsiniz.';

                warningMessage.classList.remove('hidden');
                return;
            }

            if (!types.length) {
                warningMessage.textContent =
                    'Kullanılabilir bilet türü bulunamadı.';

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

    function render() {
        list.innerHTML = '';

        emptyMessage.classList.toggle('hidden', selected.length > 0);

        submitButton.disabled = selected.length === 0;

        buttons.forEach(button => {
            const id = Number(button.dataset.seatId);

            const isSelected = selected.some(item => item.id === id);

            button.className = baseClass + (
                isSelected
                    ? 'bg-red-600 text-white'
                    : button.dataset.idleClass
            );
        });

        selected.forEach((item, index) => {
            const li = document.createElement('li');

            li.className = 'rounded-lg bg-neutral-800 p-3';

            const options = types.map(type => `
                <option value="${type.id}"
                    ${Number(type.id) === item.typeId ? 'selected' : ''}>
                    ${type.name}
                </option>
            `).join('');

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

                <input type="hidden"a
                    name="seats[${index}][ticket_type_id]"
                    value="${item.typeId}">
            `;

            li.querySelector('.remove-seat').addEventListener('click', () => {
                toggle(item.id, item.label);
            });

            li.querySelector('.ticket-type').addEventListener('change', event => {
                item.typeId = Number(event.target.value);
                render();
            });

            list.appendChild(li);
        });

        totalElement.textContent = money(
            selected.reduce((sum, item) => sum + unit(item), 0)
        );
    }

    // Koltuk tıklamalarını harita üzerinden yakala.
    container.addEventListener('click', event => {
        const button = event.target.closest('.seat-button');

        if (!button || button.disabled) return;

        toggle(
            Number(button.dataset.seatId),
            button.dataset.seatLabel
        );
    });

    render();
})();

    </script>
@endpush
@endsection
