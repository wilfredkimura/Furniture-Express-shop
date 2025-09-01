@extends('layouts.app')

@section('title', $blog->title)

@section('content')
    <section class="blog py-5">
        <div class="container">
            <h1 class="mb-4">{{ $blog->title }}</h1>
            <p class="text-muted mb-4">Posted by {{ $blog->user->name }} on {{ $blog->published_at->format('M d, Y') }}</p>
            @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" class="img-fluid rounded mb-4" alt="{{ $blog->title }}" style="max-height: 400px; object-fit: cover;">
            @else
                <img src="https://via.placeholder.com/400x300?text={{ $blog->title }}" class="img-fluid rounded mb-4" alt="{{ $blog->title }}">
            @endif
            <div class="blog-content">
                {!! nl2br(e($blog->content)) !!}
            </div>
            <div class="mt-4">
                <a href="{{ route('blog.index') }}" class="btn btn-outline-primary">Back to Blog</a>
            </div>
        </div>
    </section>
@endsection