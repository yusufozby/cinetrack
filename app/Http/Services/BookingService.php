<?php

namespace App\Http\Services;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function create(Showtime $showtime, array $selections, int $userId): Booking
    {
        return DB::transaction(function () use ($showtime, $selections, $userId) {

            $showtime = Showtime::whereKey($showtime->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($showtime->starts_at->isPast()) {
                throw ValidationException::withMessages([
                    'seats' => 'Bu seansın tarihi geçmiş.',
                ]);
            }

            $seatIds = collect($selections)
                ->pluck('seat_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $seats = Seat::whereIn('id', $seatIds)
                ->where('hall_id', $showtime->hall_id)
                ->lockForUpdate()
                ->get();

            if ($seats->count() !== count($seatIds)) {
                throw ValidationException::withMessages([
                    'seats' => 'Geçersiz koltuk seçimi.',
                ]);
            }

            $occupied = Ticket::whereIn('seat_id', $seatIds)
                ->where('showtime_id', $showtime->id)
                ->whereHas('booking', function ($query) {
                    $query->whereIn('status', ['pending', 'paid'])
                        ->where(function ($query) {
                            $query->where('status', 'paid')
                                ->orWhere('expires_at', '>', now());
                        });
                })
                ->exists();

            if ($occupied) {
                throw ValidationException::withMessages([
                    'seats' => 'Seçtiğiniz koltuklardan biri artık dolu.',
                ]);
            }

            $booking = Booking::create([
                'user_id' => $userId,
                'showtime_id' => $showtime->id,
                'code' => Str::upper(Str::random(10)),
                'expires_at' => now()->addMinutes(15),
            ]);

            foreach ($selections as $selection) {

                $ticketType = TicketType::findOrFail(
                    $selection['ticket_type_id']
                );

                $price = $showtime->price * (1 - $ticketType->discount / 100);

                Ticket::create([
                    'booking_id' => $booking->id,
                    'user_id' => $userId,
                    'seat_id' => $selection['seat_id'],
                    'showtime_id' => $showtime->id,
                    'ticket_type_id' => $ticketType->id,
                    'price' => $price,

                ]);
            }
            foreach($seatIds as $seatId) {
                $seat = Seat::find($seatId);
                if ($seat) {
                    $seat->type = 'occupied';
                    $seat->save();
                }
            }


            return $booking;
        });
    }
}
