<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'duration',
        'release_date',
        'poster',
        'trailer_url',
        'age_rating',
        'language',
        'status',
    ];
public function genre()
{
    return $this->belongsTo(Genre::class);
}
    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }
    public function people(){
        return $this->belongsToMany(Person::class, 'movie_person', 'movie_id', 'person_id');
    }
    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}
