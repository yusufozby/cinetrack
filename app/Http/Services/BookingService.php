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

    public function save(
        Showtime $showtime,
        array $selections,
        int $userId,
        ?Booking $booking = null
    ): Booking {
        return DB::transaction(function () use (
            $showtime,
            $selections,
            $userId,
            $booking
        ) {
            $showtime = Showtime::whereKey($showtime->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($showtime->starts_at->isPast()) {
                throw ValidationException::withMessages([
                    'seats' => 'Bu seansın tarihi geçmiş.',
                ]);
            }

            // Düzenleme modundaki rezervasyonu kontrol et.
            if ($booking) {
                $booking = Booking::whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $booking->user_id !== $userId ||
                    $booking->showtime_id !== $showtime->id ||
                    $booking->status !== 'pending' ||
                    $booking->expires_at->isPast()
                ) {
                    throw ValidationException::withMessages([
                        'seats' => 'Bu rezervasyon düzenlenemez.',
                    ]);
                }
            }

            $seatIds = collect($selections)
                ->pluck('seat_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (
                empty($seatIds) ||
                count($seatIds) !== count(array_unique($seatIds))
            ) {
                throw ValidationException::withMessages([
                    'seats' => 'Geçersiz koltuk seçimi.',
                ]);
            }

            if (count($seatIds) > 8) {
                throw ValidationException::withMessages([
                    'seats' => 'En fazla 8 koltuk seçebilirsiniz.',
                ]);
            }

            $seats = Seat::whereIn('id', $seatIds)
                ->where('hall_id', $showtime->hall_id)
                ->lockForUpdate()
                ->get();

            if ($seats->count() !== count($seatIds)) {
                throw ValidationException::withMessages([
                    'seats' => 'Geçersiz koltuk seçimi.',
                ]);
            }

            // Başka rezervasyonlara ait dolu koltukları kontrol et.
            $occupiedQuery = Ticket::whereIn('seat_id', $seatIds)
                ->where('showtime_id', $showtime->id)
                ->whereHas('booking', function ($query) {
                    $query->whereIn('status', ['pending', 'paid'])
                        ->where(function ($query) {
                            $query->where('status', 'paid')
                                ->orWhere('expires_at', '>', now());
                        });
                });

            if ($booking) {
                $occupiedQuery->where('booking_id', '!=', $booking->id);
            }

            if ($occupiedQuery->exists()) {
                throw ValidationException::withMessages([
                    'seats' => 'Seçtiğiniz koltuklardan biri artık dolu.',
                ]);
            }

            // Yeni rezervasyon oluştur veya mevcut rezervasyonu kullan.
            if (!$booking) {
                $booking = Booking::create([
                    'user_id' => $userId,
                    'showtime_id' => $showtime->id,
                    'code' => Str::upper(Str::random(10)),
                    'expires_at' => $showtime->starts_at,
                ]);
            } else {
                $booking->tickets()->delete();
            }

            foreach ($selections as $selection) {
                $ticketType = TicketType::findOrFail(
                    $selection['ticket_type_id']
                );

                $price = $showtime->price * (
                    1 - $ticketType->discount_rate / 100
                );

                Ticket::create([
                    'booking_id' => $booking->id,
                    'user_id' => $userId,
                    'seat_id' => $selection['seat_id'],
                    'showtime_id' => $showtime->id,
                    'ticket_type_id' => $ticketType->id,
                    'price' => $price,
                ]);
            }

            // Bilet toplamını yeniden hesapla ve eski kuponu sıfırla.
            $booking->update([
                'coupon_id' => null,
                'discount_amount' => 0,
                'total_price' => $booking->tickets()->sum('price'),
            ]);

            return $booking;
        });
    }
}
