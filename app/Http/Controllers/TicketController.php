<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'showtime.movie',
            'showtime.hall.cinema',
            'tickets.seat',
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

        $upcoming = $bookings
            ->filter(fn ($booking) => $booking->showtime->starts_at->isFuture());

        $past = $bookings
            ->filter(fn ($booking) => $booking->showtime->starts_at->isPast());

        return view('tickets.index', compact('upcoming', 'past'));
    }
    public function show(Booking $booking)
    {

        $booking->load([
            'showtime.movie',
            'showtime.hall.cinema',
            'tickets.seat',
        ]);

        return view('tickets.show', compact('booking'));
    }
}
