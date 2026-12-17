<?php

namespace App\Http\Services;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\TicketType;

class ShowtimeService
{
    public function getSeatSelectionData(
        Showtime $showtime,
        ?Booking $booking = null
    ): array {
        $showtime->loadMissing([
            'movie',
            'hall.cinema',
            'hall.seats',
        ]);

        if ($booking) {
            $booking->loadMissing([
                'tickets.seat',
                'tickets.ticketType',
            ]);
        }

        $takenSeatIds = Ticket::query()
            ->where('showtime_id', $showtime->id)
            ->whereHas('booking', function ($query) use ($booking) {
                $query->whereIn('status', ['pending', 'paid']);

                $query->where(function ($query) {
                    $query->where('status', 'paid')
                        ->orWhere('expires_at', '>', now());
                });

                if ($booking) {
                    $query->where('id', '!=', $booking->id);
                }
            })
            ->pluck('seat_id')
            ->toArray();

        $ticketTypes = TicketType::query()
            ->get()
            ->map(fn ($type) => [
                'id' => $type->id,
                'name' => $type->name,
                'discount' => (float) $type->discount_rate,
            ]);

        $selectedSeats = $booking
            ? $booking->tickets->map(fn ($ticket) => [
                'id' => $ticket->seat_id,
                'label' => $ticket->seat->row . $ticket->seat->number,
                'typeId' => $ticket->ticket_type_id,
            ])->values()
            : [];

        return [
            'showtime' => $showtime,
            'seats' => $showtime->hall->seats,
            'takenSeatIds' => $takenSeatIds,
            'ticketTypesJson' => $ticketTypes->toJson(),
            'selectedSeats' => $selectedSeats,
        ];
    }


}
