@extends('layouts.app')

@section('title', 'Manage Blogs')

@section('content')
    <section class="admin-blogs py-5">
        <div class="container">
            <h1 class="mb-4">Manage Blog Posts</h1>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="mb-4">
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">Create New Post</a>
            </div>
            @if ($blogs->isEmpty())
                <p>No blog posts available.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Excerpt</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->title }}</td>
                                    <td>{{ \Str::limit($blog->excerpt, 50) }}</td>
                                    <td>{{ $blog->published_at ? 'Published on ' . $blog->published_at->format('M d, Y') : 'Draft' }}</td>
                                    <td>
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-primary">Edit</a>
                                        @if(!$blog->published_at)
                                            <form action="{{ route('admin.blogs.publish', $blog) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Publish this post now?')">Publish</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Manage Blogs')

@section('content')
    <section class="admin-blogs py-5">
        <div class="container">
            <h1 class="mb-4">Manage Blog Posts</h1>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="mb-4">
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">Create New Post</a>
            </div>
            @if ($blogs->isEmpty())
                <p>No blog posts available.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Excerpt</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->title }}</td>
                                    <td>{{ \Str::limit($blog->excerpt, 50) }}</td>
                                    <td>{{ $blog->published_at ? 'Published on ' . $blog->published_at->format('M d, Y') : 'Draft' }}</td>
                                    <td>
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-primary">Edit</a>
                                        @if(!$blog->published_at)
                                            <form action="{{ route('admin.blogs.publish', $blog) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Publish this post now?')">Publish</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection