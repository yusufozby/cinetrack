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

}
