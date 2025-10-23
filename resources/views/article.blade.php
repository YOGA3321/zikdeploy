<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeoFilm - Articles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">NeoFilm</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Catalog</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('articles.index') }}">Articles</a></li>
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
            <div class="col-lg-8">
                <h1 class="mb-4">Articles</h1>

                @forelse($articles as $article)
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="fw-bold mb-3">{{ $article->title }}</h2>

                            <p class="text-muted mb-4">
                                Published on {{ $article->created_at->format('F j, Y') }}
                            </p>

                            <hr>

                            <div class="article-content" style="white-space: pre-wrap;">
                                {{ $article->content }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info text-center">
                        <h4 class="alert-heading">No Articles Yet!</h4>
                        <p>There are no articles published. Please check back later.</p>
                    </div>
                @endforelse
                
            </div>
        </div>
    </main>
    <footer class="text-center py-4 bg-white mt-5">
        <p class="mb-0">NeoFilm</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>