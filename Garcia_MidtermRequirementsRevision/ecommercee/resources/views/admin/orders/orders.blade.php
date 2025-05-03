@extends('admin.layout')

@section('title', 'Orders')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Customer Orders</h4>
    <form method="GET" action="{{ url('/admin/orders') }}" class="row g-2 mb-4 align-items-center">
        <div class="col-md-5 position-relative">
            <input type="text" name="search" class="form-control form-control-sm ps-4" placeholder="Search by Customer Name" value="{{ request('search') }}">
            <button type="submit" class="search-icon-btn">
                <i class="bi bi-search"></i>
            </button>
        </div>
        <div class="col-md-3 ms-auto">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Date & Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->product_name }}</td>
                        <td>{{ $order->quantity ?? 'N/A' }}</td>
                        <td>₱{{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <form action="{{ url('/admin/orders/update-status/' . $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="Pending" {{ strtolower($order->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Completed" {{ strtolower($order->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="Cancelled" {{ strtolower($order->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y - h:i A') }}</td>
                        <td>
                            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-muted text-center">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .search-icon-btn {
        position: absolute;
        top: 50%;
        left: 10px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        padding: 0;
        margin: 0;
        color: #6c757d;
    }

    .search-icon-btn:hover,
    .search-icon-btn:focus {
        background: transparent;
        outline: none;
        box-shadow: none;
        color: #495057;
    }

    .form-control.ps-4 {
        padding-left: 2rem !important;
    }
</style>
@endsection
