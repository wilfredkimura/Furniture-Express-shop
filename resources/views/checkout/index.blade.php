@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1>Checkout</h1>
    <p>Total: ${{ $total }}</p>
    <form action="{{ route('checkout.process') }}" method="POST">
    @csrf
    <button type="submit">Complete Order</button>
</form>
@endsection