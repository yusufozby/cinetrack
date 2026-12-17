<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
protected $fillable = [
        'user_id',
        'showtime_id',
        'status',
        'expires_at',
        'code',
        'coupon_id'

    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

public function coupon()
{
    return $this->belongsTo(Coupon::class);
}
    public function showtime()
    {
        return $this->belongsTo(Showtime::class,'showtime_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
    protected function casts(): array
{
    return [
        'expires_at' => 'datetime',
    ];

}

public function totalPrice(): float
{
    $tickets = Ticket::with('ticketType')
        ->where('booking_id', $this->id)
        ->get();

    $total = $tickets->sum(function ($ticket) {

        $rate = (float) ($ticket->ticketType->discount_rate ?? 0);

        return round(
            $ticket->price * (100 - $rate) / 100,
            2
        );

    });

    // Kupon indirimi
    return max(0, round($total - (float) $this->discount_amount, 2));
}
}
