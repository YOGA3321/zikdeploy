<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Article;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query()->with('description');

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $movies = $query->latest()->paginate(12);

        return view('home', compact('movies'));
    }

    public function articles()
    {
        $articles = Article::latest()->get();

        return view('article', compact('articles'));
    }
}
