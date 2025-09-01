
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
                    @forelse($products->take(9) as $product)
                        <div class="col-md-4 col-sm-6 mb-4">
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
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary">View</a>
                                        <button class="btn btn-primary cart-add" data-product-id="{{ $product->id }}" title="Add to Cart">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center">No products available.</p>
                    @endforelse
                @else
                    <!-- Guest Teaser Products -->
                    @foreach([
                        ['name' => 'Cozy Sofa', 'price' => 499.99, 'image' => 'Cozy+Sofa', 'desc' => 'Elegant comfort awaits.'],
                        ['name' => 'Oak Table', 'price' => 799.99, 'image' => 'Oak+Table', 'desc' => 'Timeless dining elegance.'],
                        ['name' => 'Luxury Bed', 'price' => 1299.99, 'image' => 'Luxury+Bed', 'desc' => 'Rest in style.'],
                        ['name' => 'Modern Chair', 'price' => 249.99, 'image' => 'Modern+Chair', 'desc' => 'Sleek and stylish seating.'],
                        ['name' => 'Rustic Bookshelf', 'price' => 399.99, 'image' => 'Rustic+Bookshelf', 'desc' => 'Organize with charm.'],
                        ['name' => 'Vintage Lamp', 'price' => 149.99, 'image' => 'Vintage+Lamp', 'desc' => 'Warm, classic lighting.']
                    ] as $teaser)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card">
                                <img src="https://via.placeholder.com/300x200?text={{ $teaser['image'] }}" class="card-img-top" alt="{{ $teaser['name'] }}">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $teaser['name'] }}</h5>
                                    <p class="card-text">{{ $teaser['desc'] }}</p>
                                    <p class="card-text fw-bold">${{ number_format($teaser['price'], 2) }}</p>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Login to View</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            @if (Auth::check())
                <div class="text-center mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Explore All Products</a>
                </div>
            @endif
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Blog</h2>
            <div class="row">
                @foreach([
                    [
                        'title' => '5 Tips for Choosing the Perfect Sofa',
                        'excerpt' => 'Discover how to select a sofa that complements your style and space.',
                        'image' => 'https://via.placeholder.com/300x200?text=Sofa+Tips',
                        'link' => '#'
                    ],
                    [
                        'title' => 'Why Oak Furniture Never Goes Out of Style',
                        'excerpt' => 'Explore the timeless appeal of oak furniture for your home.',
                        'image' => 'https://via.placeholder.com/300x200?text=Oak+Furniture',
                        'link' => '#'
                    ],
                    [
                        'title' => 'Creating a Cozy Bedroom Retreat',
                        'excerpt' => 'Tips for transforming your bedroom into a relaxing haven.',
                        'image' => 'https://via.placeholder.com/300x200?text=Cozy+Bedroom',
                        'link' => '#'
                    ],
                    [
                        'title' => 'How to Mix Modern and Vintage Styles',
                        'excerpt' => 'Learn to blend contemporary and classic furniture for a unique look.',
                        'image' => 'https://via.placeholder.com/300x200?text=Modern+Vintage',
                        'link' => '#'
                    ],
                    [
                        'title' => 'Sustainable Furniture Choices for 2025',
                        'excerpt' => 'Eco-friendly furniture trends to watch this year.',
                        'image' => 'https://via.placeholder.com/300x200?text=Sustainable+Furniture',
                        'link' => '#'
                    ],
                    [
                        'title' => 'Maximizing Small Spaces with Smart Furniture',
                        'excerpt' => 'Clever furniture solutions for compact living areas.',
                        'image' => 'https://via.placeholder.com/300x200?text=Small+Spaces',
                        'link' => '#'
                    ]
                ] as $post)
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card">
                            <img src="{{ $post['image'] }}" class="card-img-top" alt="{{ $post['title'] }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post['title'] }}</h5>
                                <p class="card-text">{{ $post['excerpt'] }}</p>
                                <a href="{{ $post['link'] }}" class="btn btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="#" class="btn btn-primary">View All Posts</a>
            </div>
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