<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        // $movies = Movie::query()
        //     ->with(['people', 'genre'])
        //     ->when($request->filled('q'), function ($query) use ($request) {
        //         $search = $request->q;

        //         $query->where(function ($q) use ($search) {
        //             $q->where('title', 'like', "%{$search}%")
        //                 ->orWhere('description', 'like', "%{$search}%")
        //                 ->orWhere('slug', 'like', "%{$search}%");
        //         });
        //     })
        //     ->when($request->filled('status'), fn ($query) =>
        //         $query->where('status', $request->status)
        //     )
        //     ->when($request->filled('genre'), fn ($query) =>
        //         $query->whereHas('genre', fn ($g) =>
        //             $g->where('slug', $request->genre)
        //         )
        //     )
        //     ->latest()
        //     ->paginate(15)
        //     ->withQueryString();

        $movies = Movie::search($request->q)->paginate(15);
        $genres = Genre::all();

        return view('movies.index', compact('movies', 'genres'));
    }

    public function show(Movie $movie)
    {
        $movie->load([
            'genre',
            'people',
        ]);

        $showtimes = $movie->showtimes()
            ->with('hall.cinema')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        $byDate = $showtimes->groupBy(
            fn ($showtime) => $showtime->starts_at->toDateString()
        );

        return view('movies.show', compact(
            'movie',
            'showtimes',
            'byDate'
        ));
    }
}
