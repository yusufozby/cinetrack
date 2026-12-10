<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    use HasFactory;

    protected $casts = [
        'starts_at' => 'datetime',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
    public function takenSeatIds(): array
{
    // Süresi dolmuş veya geçersiz rezervasyonları temizle
    Booking::where('showtime_id', $this->id)
        ->where('status', '!=', 'paid')

        ->get();

    // Kalan her bilet = dolu koltuk
    return Ticket::where('showtime_id', $this->id)
        ->pluck('seat_id')
        ->all();
}
}
