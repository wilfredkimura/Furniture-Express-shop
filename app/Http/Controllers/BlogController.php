<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->paginate(9);
        return view('blog.index', compact('blogs'));
    }

    public function show(Blog $blog)
    {
        if (!$blog->published_at || $blog->published_at > now()) {
            abort(404, 'Blog post not found or not published.');
        }
        return view('blog.show', compact('blog'));
    }
}