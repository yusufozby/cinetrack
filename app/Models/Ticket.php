<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'booking_id',
        'seat_id',
        'ticket_type_id',
        'showtime_id',
        'user_id',
        'price',
    ];
    use HasFactory;

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }
    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }
    public function showtime(){
        return $this->belongsTo(Showtime::class);
    }

}
