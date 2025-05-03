@extends('user.layouts')

@section('title', 'My Orders')

@section('content')
<div class="container py-4">
    <div class="bg-white p-4 rounded shadow-sm">
        <h4 class="mb-4 text-center">My Orders</h4>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            @if($orders->isEmpty())
                <p class="text-muted text-center">You have no orders yet.</p>
            @else
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Ordered At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            @php
                                $product = DB::table('products')->where('id', $order->product_id)->first();
                            @endphp
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $product->name ?? 'Product not found' }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>₱{{ number_format($order->total_price, 2) }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y h:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
