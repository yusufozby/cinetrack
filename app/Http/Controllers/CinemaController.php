<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;

class CinemaController extends Controller
{

public function index(Request $request)
{
    $cinemas = Cinema::query()
        ->where('is_active', true)
        ->withCount('halls')
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        })
        ->when($request->city, function ($query, $city) {
            $query->where('city', 'like', "%{$city}%");
        })
        ->latest()
        ->paginate(9);

    return view('cinemas.index', compact('cinemas'));
}
public function show(Cinema $cinema)
{
    return view('cinemas.show', compact('cinema'));
}

    //
}
