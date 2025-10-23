<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function show(Movie $movie)
    {

        $movie->load(['description', 'reviews.user']);

        return view('movies.show', compact('movie'));
    }
}
