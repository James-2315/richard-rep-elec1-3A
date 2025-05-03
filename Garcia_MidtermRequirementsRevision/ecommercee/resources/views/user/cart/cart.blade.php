@extends('user.layouts')

@section('title', 'Cart')

@section('content')
<div class="container py-4">
    <div class="bg-white p-4 rounded shadow-sm">
        <h4 class="mb-4 text-center">Your Cart</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th style="width: 160px;">Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(session('cart') && count(session('cart')) > 0)
                        @foreach(session('cart') as $id => $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>
                                    <form action="{{ route('user.cart.update', $id) }}" method="POST" class="d-flex justify-content-center align-items-center">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" name="action" value="decrease" class="btn btn-outline-secondary btn-sm">−</button>
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" class="form-control form-control-sm mx-2 text-center" style="width: 60px;" min="1">
                                        <button type="submit" name="action" value="increase" class="btn btn-outline-secondary btn-sm">+</button>
                                    </form>
                                </td>
                                <td>₱{{ number_format($item['price'], 2) }}</td>
                                <td>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                <td>
                                    <form action="{{ route('user.cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-muted text-center">Your cart is empty!</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        @if(session('cart') && count(session('cart')) > 0)
        <div class="d-flex justify-content-end my-3">
            <div class="fs-5 text-black">
                Total: ₱{{ number_format(array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], session('cart'))), 2) }}
            </div>
        </div>
        <div class="d-flex justify-content-end">
            <form action="{{ route('user.checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="background-color: #146ca4; color: white; box-shadow: none;">
                    <i class="bi bi-cart-check"></i> Checkout
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
