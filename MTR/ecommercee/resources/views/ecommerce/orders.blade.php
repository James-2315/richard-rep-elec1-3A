@extends('ecommerce.layout')

@section('title', 'Orders')

@section('content')
    <h2>Customer Orders</h2>
    <a href="{{ url('/orders/create') }}" class="btn btn-success mb-3">Add Order</a>

    <table class="table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
    <tr>
        <td>{{ $order->customer_name }}</td>
        <td>{{ $order->product_name }}</td>
        <td>{{ $order->quantity ?? 'N/A' }}</td> 
        <td>₱{{ $order->total_price }}</td>
        <td>
        <form action="{{ url('/orders/update-status/'.$order->id) }}" method="POST">
        @csrf
        <select name="status" class="form-select" onchange="this.form.submit()">
        <option value="Pending" {{ trim(strtolower($order->status)) == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="Completed" {{ trim(strtolower($order->status)) == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="Cancelled" {{ trim(strtolower($order->status)) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </form>
        </td>
        <td>
            <form action="{{ url('/orders/delete/'.$order->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">
                    Delete
                </button>
            </form>
        </td>
    </tr>
@endforeach

        </tbody>
    </table>
@endsection
