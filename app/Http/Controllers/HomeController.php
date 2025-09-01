<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch the 3 latest published blog posts
        $latestBlogs = Blog::where('published_at', '<=', now())
                          ->orderBy('published_at', 'desc')
                          ->take(3)
                          ->get();

        // Fetch 9 featured products
        $products = Product::orderBy('created_at', 'desc')
                          ->take(9)
                          ->get();

        return view('welcome', compact('latestBlogs', 'products'));
    }
}