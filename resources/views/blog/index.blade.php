@extends('layouts.app')

@section('title', 'Our Blog')

@section('content')
    <section class="blog py-5">
        <div class="container">
            <h1 class="text-center mb-5">Furniture Express Blog</h1>
            @if ($blogs->isEmpty())
                <p class="text-center">No blog posts available.</p>
            @else
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card">
                                @if($blog->image)
                                    <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                                @else
                                    <img src="https://via.placeholder.com/300x200?text={{ $blog->title }}" class="card-img-top" alt="{{ $blog->title }}">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $blog->title }}</h5>
                                    <p class="card-text">{{ \Str::limit($blog->excerpt, 80) }}</p>
                                    <p class="text-muted small">Posted by {{ $blog->user->name }} on {{ $blog->published_at->format('M d, Y') }}</p>
                                    <a href="{{ route('blog.show', $blog) }}" class="btn btn-outline-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection