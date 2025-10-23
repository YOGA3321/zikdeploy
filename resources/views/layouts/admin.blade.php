<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NeoFilm - Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex" style="min-height: 100vh;">
        <div class="d-flex flex-column p-3 text-white bg-dark" style="width: 280px;">
            
            <a href="{{ route('admin.movies.index') }}" class="navbar-brand fw-bold mb-4">Dashboard</a>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.movies.index') }}" 
                       class="nav-link text-white {{ request()->routeIs('admin.movies.*') ? 'active' : '' }}">
                       Catalog Management
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.articles.index') }}" 
                        class="nav-link text-white {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                            Article Management
                    </a>
                </li>
            </ul>
            <hr>
            <a href="{{ route('home') }}" class="nav-link text-white">Back to Site</a>
        </div>
        
        <main class="flex-grow-1 p-4" style="background-color: #f8f9fa;">
            
            @yield('content') 

        </main> 
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>