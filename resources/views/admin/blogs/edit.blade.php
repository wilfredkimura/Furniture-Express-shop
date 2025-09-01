@extends('layouts.app')

@section('title', 'Edit Blog Post')

@section('content')
    <section class="admin-blogs py-5">
        <div class="container">
            <h1 class="mb-4">Edit Blog Post</h1>
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
                </div>
                <div class="mb-3">
                    <label for="excerpt" class="form-label">Excerpt</label>
                    <textarea name="excerpt" id="excerpt" class="form-control" rows="4" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea name="content" id="content" class="form-control" rows="8" required>{{ old('content', $blog->content) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" class="img-fluid mt-2" style="max-height: 100px;" alt="{{ $blog->title }}">
                    @endif
                </div>
                <div class="mb-3">
                    <label for="published_at" class="form-label">Publish Date (leave blank for draft)</label>
                    <input type="datetime-local" name="published_at" id="published_at" class="form-control" value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update Post</button>
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-primary">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection