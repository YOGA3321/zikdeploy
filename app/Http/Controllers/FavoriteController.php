<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Movie;


class FavoriteController extends Controller
{
    public function toggle(Movie $movie)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->favorites()->toggle($movie->id);

        return back()->with('success', 'Favorite status updated!');
    }


    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role == 1) {

            return redirect()->route('admin.movies.index');
        }

        return redirect()->route('home');
    }

    public function showFavorites()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();


        $favoriteMovies = $user->favorites()->with('description')->latest()->get();

        return view('dashboard', compact('favoriteMovies'));
    }
}
