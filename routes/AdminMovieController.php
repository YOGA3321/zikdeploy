<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\DescriptionFilm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMovieController extends Controller
{

    public function index()
    {
        $movies = Movie::with('description')->latest()->get();
        return view('admin.dashboard', compact('movies'));
    }


    public function create()
    {
        return view('admin.form');
    }


    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'release_date' => 'required|date',
            'genre' => 'required|string',
            'director' => 'required|string',
            'actors' => 'required|string',
            'synopsis' => 'required|string',
            'duration' => 'required|string',
            'poster_url' => 'nullable|url',
            'trailer_url' => 'nullable|url',
        ]);

        try {
            DB::beginTransaction();

            $movie = Movie::create([
                'title' => $request->title,
                'release_date' => $request->release_date,
            ]);

            $movie->description()->create([
                'genre' => $request->genre,
                'director' => $request->director,
                'actors' => $request->actors,
                'synopsis' => $request->synopsis,
                'duration' => $request->duration,
                'poster_url' => $request->poster_url,
                'trailer_url' => $request->trailer_url,
            ]);

            DB::commit();

            return redirect()->route('admin.movies.index')->with('success', 'Movie added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to add movie: ' . $e->getMessage());
        }
    }
}
