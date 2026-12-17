<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Movie extends Model
{
    use HasFactory,Searchable;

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
    public function toSearchableArray(): array
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'slug' => $this->slug,
        'description' => $this->description,
        'release_date' => $this->release_date?->toDateString(),
        'language' => $this->language,
        'status' => $this->status,
    ];
}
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
