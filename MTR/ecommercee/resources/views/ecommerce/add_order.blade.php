@extends('ecommerce.layout')

@section('title', 'Add Order')

@section('content')
    <h2>Add Customer Order</h2>

    <form action="{{ url('/orders/store') }}" method="POST">
        @csrf
        <div class="mb-2">
            <input type="text" name="customer_name" class="form-control" placeholder="Customer Name" required>
        </div>
        <div class="mb-2">
            <input type="hidden" name="customer_id" value="1">
        </div>
        <div class="mb-2">
            <select name="product_id" class="form-control" required>
                <option value="" disabled selected>Select Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} - ₱{{ $product->price }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
        <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>

        </div>
        <button type="submit" class="btn btn-primary">Add Order</button>
    </form>
@endsection
