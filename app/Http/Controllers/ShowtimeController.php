<?php

namespace App\Http\Controllers;

use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\TicketType;

class ShowtimeController extends Controller
{
    public function seats(Showtime $showtime)
    {
        $showtime->load([
            'movie',
            'hall.cinema',
            'hall.seats',
        ]);
        $seats = $showtime->hall->seats;
       $takenSeatIds = Ticket::where('showtime_id', $showtime->id)->pluck('seat_id')->all();
        $ticketTypes = TicketType::all();
        $ticketTypesJson = $ticketTypes->map(function ($type) {
            return [
                'id' => $type->id,
                'name' => $type->name,
                'discount' => (float) $type->discount_rate,
            ];
        })->values()->toJson();

        return view('showtimes.seats', compact(
            'showtime',
            'seats',
            'takenSeatIds',
            'ticketTypes',
            'ticketTypesJson'
        ));
    }
}
