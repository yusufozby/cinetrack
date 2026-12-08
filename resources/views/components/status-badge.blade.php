@props(['status'])

@php
    $map = [
        'pending'   => ['Ödeme bekliyor', 'bg-amber-500/15 text-amber-400'],
        'confirmed' => ['Onaylandı',      'bg-green-500/15 text-green-400'],
        'cancelled' => ['İptal edildi',   'bg-neutral-500/15 text-neutral-400'],
        'expired'   => ['Süresi doldu',   'bg-red-500/15 text-red-400'],
    ];
    [$label, $cls] = $map[$status] ?? [$status, 'bg-neutral-500/15 text-neutral-400'];
@endphp

<span class="inline-block rounded-full px-2.5 py-1 text-xs font-medium {{ $cls }}">{{ $label }}</span>
