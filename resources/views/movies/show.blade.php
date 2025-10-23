<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - NeoFilm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">NeoFilm</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Catalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Articles</a></li>
                </ul>
                <div class="d-flex">
                    @auth
                        <a href="{{ route('favorites.show') }}" class="btn btn-outline-primary me-2">My Favorites</a>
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
            <div class="col-lg-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <img src="{{ $movie->description->poster_url ? asset('storage/' . $movie->description->poster_url) : 'https://via.placeholder.com/400x600' }}" 
                                     class="img-fluid rounded w-100" alt="{{ $movie->title }}">
                            </div>

                            <div class="col-md-8 ps-md-5">
                                <h1 class="fw-bold mb-3">{{ $movie->title }}</h1>
                                
                                <p class="text-muted">
                                    {{ $movie->release_date }} | {{ $movie->description->duration }} minutes | {{ $movie->description->genre }}
                                </p>
                                
                                <h5 class="fw-bold mt-4">Synopsis</h5>
                                <p>{{ $movie->description->synopsis }}</p>

                                <h5 class="fw-bold mt-4">Director</h5>
                                <p>{{ $movie->description->director }}</p>

                                <h5 class="fw-bold mt-4">Actors</h5>
                                <p>{{ $movie->description->actors }}</p>
                                
                                @auth
                                <form action="{{ route('movies.favorite', $movie) }}" method="POST" class="mt-4">
                                    @csrf
                                    @if(Auth::user()->favorites()->where('movie_id', $movie->id)->exists())
                                        <button type="submit" class="btn btn-danger">❤️ Remove from Favorites</button>
                                    @else
                                        <button type="submit" class="btn btn-success">🤍 Add to Favorites</button>
                                    @endif
                                </form>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-md-5">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-3">Leave a Review</h4>
                                @auth
                                <form action="{{ route('reviews.store', $movie) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="rating" class="form-label">Rating (1-5)</label>
                                        <select name="rating" id="rating" class="form-select" required>
                                            <option value="">Choose a rating</option>
                                            <option value="1">1 Star</option>
                                            <option value="2">2 Stars</option>
                                            <option value="3">3 Stars</option>
                                            <option value="4">4 Stars</option>
                                            <option value="5">5 Stars</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="comment" class="form-label">Comment</label>
                                        <textarea name="comment" id="comment" rows="4" class="form-control" placeholder="Write your review..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit Review</button>
                                </form>
                                @else
                                <div class="alert alert-info">
                                    Please <a href="{{ route('login') }}">login</a> to leave a review.
                                </div>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <h4 class="fw-bold mb-3">User Reviews</h4>
                        @forelse($movie->reviews as $review)
                            <div class="card shadow-sm border-0 mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold">{{ $review->user->name }}</h6>
                                        <span class="text-warning">★ {{ $review->rating }}/5</span>
                                    </div>
                                    <p class="mb-0 mt-2">{{ $review->comment }}</p>
                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @empty
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center text-muted">
                                    <p class="mb-0 p-3">Be the first to review this movie!</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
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