<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),

            'description' => fake()->paragraphs(3, true),

            'duration' => fake()->numberBetween(70, 180),

            'release_date' => fake()
                ->dateTimeBetween('-20 years', 'now')
                ->format('Y-m-d'),

            'poster' => fake()->imageUrl(500, 750),

            'trailer_url' => 'https://www.youtube.com/watch?v='
                . fake()->regexify('[A-Za-z0-9_-]{11}'),

            'age_rating' => fake()->randomElement([
                '0+',
                '7+',
                '13+',
                '18+',
            ]),

            'language' => fake()->randomElement([
                'Türkçe',
                'İngilizce',
                'Fransızca',
                'Almanca',
                'Japonca',
            ]),

            'status' => fake()->randomElement([
                'active',
                'inactive',
            ]),
        ];
    }
}
