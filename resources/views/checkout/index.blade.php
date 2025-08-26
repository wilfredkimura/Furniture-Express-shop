@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1>Checkout</h1>
    <p>Total: ${{ $total }}</p>
    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <!-- Mock payment fields, e.g., card number (not real) -->
        <div class="mb-3">
            <label>Card Number (Mock)</label>
            <input type="text" class="form-control" placeholder="1234-5678-9012-3456">
        </div>
        <button type="submit" class="btn btn-success">Pay (Mock)</button>
    </form>
@endsection