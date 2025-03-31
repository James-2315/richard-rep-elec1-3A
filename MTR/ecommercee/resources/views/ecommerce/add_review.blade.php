<!-- @extends('ecommerce.layout')

@section('title', 'Add Review')

@section('content')
    <h2>Add Review</h2>
    <form action="{{ url('/reviews/store') }}" method="POST">
        @csrf
        <div class="mb-2">
            <label>Product:</label>
            <select name="product_id" class="form-select" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-2">
            <label>Customer Name:</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Rating:</label>
            <select name="rating" class="form-select" required>
                <option value="1">⭐ 1</option>
                <option value="2">⭐⭐ 2</option>
                <option value="3">⭐⭐⭐ 3</option>
                <option value="4">⭐⭐⭐⭐ 4</option>
                <option value="5">⭐⭐⭐⭐⭐ 5</option>
            </select>
        </div>

        <div class="mb-2">
            <label>Comment:</label>
            <textarea name="comment" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit Review</button>
    </form>
@endsection -->
