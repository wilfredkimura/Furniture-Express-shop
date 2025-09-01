@extends('layouts.app')

@section('title', 'Blog')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Furniture Express Blog</h1>
        @if ($blogs->isEmpty())
            <p class="text-center">No blog posts available.</p>
        @else
            <div class="row">
                @foreach ($blogs as $blog)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            @if($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                            @else
                                <img src="https://via.placeholder.com/300x200?text={{ $blog->title }}" class="card-img-top" alt="{{ $blog->title }}">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">
                                    {{ $blog->title }}
                                    @if($blog->published_at && $blog->published_at->diffInDays(now()) <= 7)
                                        <span class="badge bg-success ms-2">New</span>
                                    @endif
                                </h5>
                                <p class="card-text">{{ \Str::limit($blog->excerpt, 100) }}</p>
                                <p class="text-muted small">Posted on {{ $blog->published_at->format('M d, Y') }}</p>
                                <a href="{{ route('blog.show', $blog->id) }}" class="btn btn-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $blogs->links() }}
        @endif
    </div>
@endsection