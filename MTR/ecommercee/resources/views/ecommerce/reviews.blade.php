@extends('ecommerce.layout')

@section('title', 'Reviews')

@section('content')
    <h2>Reviews</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Customer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
            <tr>
                <td>{{ $review->product_name }}</td>
                <td>{{ $review->customer_name }}</td>
                <td>{{ $review->rating }}/5</td>
                <td>{{ $review->comment }}</td>
                <td>
                    <form action="{{ url('/reviews/delete/'.$review->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this review?');">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
