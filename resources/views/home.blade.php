<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeoFilm - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">NeoFilm</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Catalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Articles</a></li>
                </ul>

                <div class="d-flex">
                    @auth
                        <<a href="{{ route('favorites.show') }}" class="btn btn-outline-primary me-2">My Favorites</a>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <h1 class="mb-4">Catalog</h1>
                <form action="{{ route('home') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search for a movie..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </form>
                
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @forelse($movies as $movie)
                        <div class="col">
                            <div class="card h-100">
                                <img src="{{ $movie->description->poster_url ? asset('storage/' . $movie->description->poster_url) : 'https://via.placeholder.com/400x600' }}" >
                                <div class="card-body">
                                    <h5 class="card-title">{{ $movie->title }}</h5>
                                    <p class="card-text">{{ Str::limit($movie->description->synopsis, 100) }}</p>
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('movies.show', $movie) }}" class="btn btn-primary btn-sm">Read More</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <h4 class="alert-heading">No Movies Found!</h4>
                                <p>There are no movies matching your search or no movies uploaded yet.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-4">
                    {{ $movies->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </main>
    <footer class="text-center py-4 bg-white mt-5">
        <p class="mb-0">NeoFilm</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>