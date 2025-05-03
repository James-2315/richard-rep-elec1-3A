@extends('user.layouts')

@section('title', 'Write Reviews')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Write a Review for Your Purchased Items</h2>

    @foreach ($products as $product)
        <div class="card mb-4">
            <div class="card-body">
                <h5>{{ $product->name }}</h5>
                <form action="{{ route('user.review.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="mb-2">
                        <label for="customer_name_{{ $product->id }}" class="form-label">Your Name</label>
                        <input type="text" name="customer_name" id="customer_name_{{ $product->id }}" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label for="rating_{{ $product->id }}" class="form-label">Rating</label>
                        <select name="rating" id="rating_{{ $product->id }}" class="form-select" required>
                            <option value="1">⭐ 1</option>
                            <option value="2">⭐⭐ 2</option>
                            <option value="3">⭐⭐⭐ 3</option>
                            <option value="4">⭐⭐⭐⭐ 4</option>
                            <option value="5">⭐⭐⭐⭐⭐ 5</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="comment_{{ $product->id }}" class="form-label">Comment</label>
                        <textarea name="comment" id="comment_{{ $product->id }}" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
