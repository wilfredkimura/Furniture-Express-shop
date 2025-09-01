@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="container">
        <h1 class="mb-4">{{ $product->name }}</h1>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row">
            <div class="col-md-6">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height: 400px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/400x300?text={{ $product->name }}" class="img-fluid rounded" alt="{{ $product->name }}">
                @endif
            </div>
            <div class="col-md-6">
                <h3 class="mb-3">${{ number_format($product->price, 2) }}</h3>
                <p class="mb-4">{{ $product->description }}</p>
                @auth
                    <div class="d-flex align-items-center mb-3">
                        <button class="btn btn-primary cart-add me-2" data-product-id="{{ $product->id }}" title="Add to Cart">
                            <i class="bi bi-cart-plus"></i>
                        </button>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">View Cart</a>
                    </div>
                @else
                    <p class="text-muted">Please <a href="{{ route('login') }}">log in</a> to add this item to your cart.</p>
                @endauth
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Back to Products</a>
        </div>
    </div>
@endsection