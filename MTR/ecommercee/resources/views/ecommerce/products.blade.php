@extends('ecommerce.layout')

@section('title', 'Products')

@section('content')
    <h2>Products</h2>

    <form action="{{ url('/products') }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-2">
            <select name="category_id" class="form-control" required>
                <option value="" selected disabled>Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <input type="text" name="name" class="form-control" placeholder="Product Name" required>
        </div>
        <div class="mb-2">
            <input type="number" name="price" class="form-control" placeholder="Price" required>
        </div>
        <div class="mb-2">
            <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
        </div>
        <div class="mb-2">
            <textarea name="description" class="form-control" placeholder="Description" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>Category</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->category_name }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td>{{ $product->description }}</td>
                <td>
                    <a href="{{ url('/products/edit/'.$product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ url('/products/delete/'.$product->id) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?');">
            Delete
        </button>
    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
