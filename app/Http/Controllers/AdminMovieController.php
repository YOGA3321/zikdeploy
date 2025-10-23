<?php

namespace App\Http\Controllers;


use App\Models\Movie;
use App\Models\DescriptionFilm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
            'poster_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'trailer_url' => 'nullable|url',
        ]);

        $posterPath = null;

        if ($request->hasFile('poster_url')) {

            $posterPath = $request->file('poster_url')->store('posters', 'public');
        }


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
                'poster_url' => $posterPath,
                'trailer_url' => $request->trailer_url,
            ]);

            DB::commit();

            return redirect()->route('admin.movies.index')->with('success', 'Movie added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($posterPath) {
                Storage::disk('public')->delete($posterPath);
            }
            return back()->with('error', 'Failed to add movie: ' . $e->getMessage());
        }
    }


    public function edit(Movie $movie)
    {

        $movie->load('description');
        return view('admin.form', compact('movie'));
    }


    public function update(Request $request, Movie $movie)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'release_date' => 'required|date',
            'genre' => 'required|string',
            'director' => 'required|string',
            'actors' => 'required|string',
            'synopsis' => 'required|string',
            'duration' => 'required|string',
            'poster_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'trailer_url' => 'nullable|url',
        ]);


        $posterPath = $movie->description->poster_url;


        if ($request->hasFile('poster_url')) {

            if ($posterPath) {
                Storage::disk('public')->delete($posterPath);
            }

            $posterPath = $request->file('poster_url')->store('posters', 'public');
        }


        try {
            DB::beginTransaction();


            $movie->update([
                'title' => $request->title,
                'release_date' => $request->release_date,
            ]);

            $movie->description()->update([
                'genre' => $request->genre,
                'director' => $request->director,
                'actors' => $request->actors,
                'synopsis' => $request->synopsis,
                'duration' => $request->duration,
                'poster_url' => $posterPath,
                'trailer_url' => $request->trailer_url,
            ]);

            DB::commit();

            return redirect()->route('admin.movies.index')->with('success', 'Movie updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update movie: ' . $e->getMessage());
        }
    }

    public function destroy(Movie $movie)
    {
        try {

            $posterPath = $movie->description->poster_url;


            $movie->delete();


            if ($posterPath) {
                Storage::disk('public')->delete($posterPath);
            }

            return back()->with('success', 'Movie deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete movie.');
        }
    }
}
