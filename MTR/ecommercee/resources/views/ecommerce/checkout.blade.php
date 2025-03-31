@extends('ecommerce.layout')

@section('title', 'Checkout')

@section('content')
    <h2>Checkout</h2>
    <form action="{{ url('/orders') }}" method="POST">
        @csrf
        <div class="mb-2">
            <input type="text" name="customer_id" class="form-control" placeholder="Customer ID" required>
        </div>
        <div class="mb-2">
            <input type="number" name="total_price" class="form-control" placeholder="Total Price" required>
        </div>
        <button type="submit" class="btn btn-success">Place Order</button>
    </form>
@endsection
