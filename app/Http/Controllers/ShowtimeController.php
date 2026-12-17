<?php

namespace App\Http\Controllers;

use App\Models\Showtime;
use App\Http\Services\BookingService;
use App\Models\Booking;

class ShowtimeController extends Controller
{
    public function __construct(
        private BookingService $bookingService
    ) {}

    public function seats(Showtime $showtime)
    {
        $data = $this->bookingService->getSeatSelectionData($showtime);

        return view('showtimes.seats', $data);
    }

    public function edit(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        abort_unless(
            $booking->status === 'pending' &&
            $booking->expires_at->isFuture(),
            403
        );

        $data = $this->bookingService->getSeatSelectionData(
            $booking->showtime,
            $booking
        );

        $data['booking'] = $booking;

        return view('showtimes.seats', $data);
    }

}
