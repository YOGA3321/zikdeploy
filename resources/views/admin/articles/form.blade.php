@extends('layouts.admin')

@section('content')
<h1 class="h2 mb-4">{{ isset($article) ? 'Edit Article' : 'Add New Article' }}</h1>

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
        
        <form action="{{ isset($article) ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST">
            @csrf
            @if(isset($article))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="title" class="form-label">Article Title</label>
                <input type="text" class="form-control" id="title" name="title" 
                       value="{{ old('title', $article->title ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" rows="10">{{ old('content', $article->content ?? '') }}</textarea>
            </div>
            
            <button type="submit" class="btn btn-success">
                {{ isset($article) ? 'Update Article' : 'Save Article' }}
            </button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection