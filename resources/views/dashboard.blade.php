<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Favorite Movies') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @forelse($favoriteMovies as $movie)
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden shadow-md">
                               <img src="{{ $movie->description->poster_url ? asset('storage/' . $movie->description->poster_url) : 'https://via.placeholder.com/400x600' }}" ... >
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-2">{{ $movie->title }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                                        {{ Str::limit($movie->description->synopsis, 100) }}
                                    </p>
                                    <a href="{{ route('movies.show', $movie) }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white text-sm font-bold py-2 px-4 rounded">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 text-center">
                                <p>You don't have any favorite movies yet.</p>
                                <a href="{{ route('home') }}" class="text-blue-500 hover:underline">Browse movies</a>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>