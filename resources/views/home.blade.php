@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="container">
        <h1>Welcome, {{ auth()->user()->name }}</h1>
        <p>Go to <a href="{{ route('products.index') }}">Products</a> to shop.</p>
    </div>
@endsection