@extends('layouts.admin')

@section('content')
<h1 class="h2 mb-4">{{ isset($movie) ? 'Edit Movie' : 'Add New Movie' }}</h1>

<div class="card shadow-sm border-0">
    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.
                <ul class="mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ isset($movie) ? route('admin.movies.update', $movie) : route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($movie))
                @method('PUT')
            @endif

            <h5 class="fw-bold">Movie Data</h5>
            <div class="mb-3">
                <label for="title" class="form-label">Movie Title</label>
                <input type="text" class="form-control" id="title" name="title" 
                       value="{{ old('title', $movie->title ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="release_date" class="form-label">Release Date</label>
                <input type="date" class="form-control" id="release_date" name="release_date" 
                       value="{{ old('release_date', $movie->release_date ?? '') }}">
            </div>

            <hr class="my-4">
            <h5 class="fw-bold">Description Data</h5>
            
            <div class="mb-3">
                <label for="genre" class="form-label">Genre</label>
                <input type="text" class="form-control" id="genre" name="genre" 
                       value="{{ old('genre', $movie->description->genre ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="director" class="form-label">Director</label>
                <input type="text" class="form-control" id="director" name="director" 
                       value="{{ old('director', $movie->description->director ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="actors" class="form-label">Actors</label>
                <input type="text" class="form-control" id="actors" name="actors" 
                       value="{{ old('actors', $movie->description->actors ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="synopsis" class="form-label">Synopsis</label>
                <textarea class="form-control" id="synopsis" name="synopsis" rows="4">{{ old('synopsis', $movie->description->synopsis ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="duration" class="form-label">Duration (in minutes)</label>
                <input type="text" class="form-control" id="duration" name="duration" 
                       value="{{ old('duration', $movie->description->duration ?? '') }}">
            </div>
            <div class="mb-3">
                 <label for="poster_url" class="form-label">Poster Image</label>
                    <input type="file" class="form-control" id="poster_url" name="poster_url">

                @if(isset($movie) && $movie->description->poster_url)
                    <div class="mt-2">
                        <small>Current Poster:</small><br>
                            <img src="{{ asset('storage/' . $movie->description->poster_url) }}" alt="Current Poster" style="max-height: 100px;">
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="trailer_url" class="form-label">Trailer URL (Embed Link)</label>
                <input type="text" class="form-control" id="trailer_url" name="trailer_url" 
                       value="{{ old('trailer_url', $movie->description->trailer_url ?? '') }}">
            </div>
            
            <button type="submit" class="btn btn-success">
                {{ isset($movie) ? 'Update Movie' : 'Save Movie' }}
            </button>
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection