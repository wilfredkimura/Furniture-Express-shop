
@extends('layouts.app')

@section('title', 'Welcome to Furniture Express')

@section('content')
    <!-- Hero Section -->
    <section class="hero text-center py-5">
        <div class="container">
            <h1 class="display-4">Furniture Express</h1>
            <p class="lead">Timeless furniture crafted for your home.</p>
            @if (!Auth::check())
                <div class="mt-4">
                    <a href="{{ route('login') }}" class="btn btn-primary mx-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary mx-2">Register</a>
                </div>
            @else
                <div class="mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Shop Now</a>
                </div>
            @endif
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-products py-5">
        <div class="container">
            <h2 class="text-center mb-5">Featured Furniture</h2>
            <div class="row">
                @if (Auth::check())
                    @forelse($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                @else
                                    <img src="https://via.placeholder.com/300x200?text={{ $product->name }}" class="card-img-top" alt="{{ $product->name }}">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <p class="card-text">{{ Str::limit($product->description, 80) }}</p>
                                    <p class="card-text fw-bold">${{ number_format($product->price, 2) }}</p>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary">View</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center">No products available.</p>
                    @endforelse
                @else
                    <!-- Guest Teaser -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="https://via.placeholder.com/300x200?text=Cozy+Sofa" class="card-img-top" alt="Teaser 1">
                            <div class="card-body">
                                <h5 class="card-title">Cozy Sofa</h5>
                                <p class="card-text">Elegant comfort awaits.</p>
                                <p class="card-text fw-bold">$499.99</p>
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">Login to View</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="https://via.placeholder.com/300x200?text=Oak+Table" class="card-img-top" alt="Teaser 2">
                            <div class="card-body">
                                <h5 class="card-title">Oak Table</h5>
                                <p class="card-text">Timeless dining elegance.</p>
                                <p class="card-text fw-bold">$799.99</p>
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">Login to View</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="https://via.placeholder.com/300x200?text=Luxury+Bed" class="card-img-top" alt="Teaser 3">
                            <div class="card-body">
                                <h5 class="card-title">Luxury Bed</h5>
                                <p class="card-text">Rest in style.</p>
                                <p class="card-text fw-bold">$1,299.99</p>
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">Login to View</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            @if (Auth::check())
                <div class="text-center mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Explore All</a>
                </div>
            @endif
        </div>
    </section>

    <!-- About Section -->
    <section class="about py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2>Our Craft</h2>
                    <p>Furniture Express brings you handpicked, high-quality furniture designed to elevate your home. With a focus on craftsmanship and sustainability, we offer timeless pieces that blend style and comfort.</p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="https://via.placeholder.com/400x300?text=Craftsmanship" alt="Craftsmanship" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter py-5 text-center">
        <div class="container">
            <h2>Stay Updated</h2>
            <p class="mb-4">Join our newsletter for exclusive offers and new arrivals.</p>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <form action="{{ route('newsletter.store') }}" method="POST" class="d-inline-block">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Your email" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </div>
            </form>
        </div>
    </section>
@endsection