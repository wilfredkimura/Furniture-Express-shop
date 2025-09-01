<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('guestHome');
    }

    public function index()
    {
        
        
        return view('home');
    }

    public function guestHome()
    {
        $products = Product::inRandomOrder()->take(3)->get(); // Fetch 3 random products
        return view('welcome', compact('products'));
    }
}