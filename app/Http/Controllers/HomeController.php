<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {


        $nowShowing = Movie::where('status', 'now_showing')
            ->orderByDesc('release_date')
            ->get();

        $comingSoon = Movie::where('status', 'coming_soon')
            ->orderBy('release_date')
            ->take(10)
            ->get();

        // Üstteki büyük alanda gösterilecek film
        $featured = $nowShowing->first();

        return view('home', compact('nowShowing', 'comingSoon', 'featured'));
    }
}
