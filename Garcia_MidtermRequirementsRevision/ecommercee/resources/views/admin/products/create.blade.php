@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h4 class="text-center mb-3">Add New Product</h4>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name">Product Name</label>
            <input type="text" name="name" class="form-control form-control-sm" required>
        </div>
        <div class="mb-3">
            <label for="price">Price</label>
            <input type="number" name="price" class="form-control form-control-sm" required>
        </div>
        <div class="mb-3">
            <label for="quantity">Quantity</label>
            <input type="number" name="quantity" class="form-control form-control-sm" required>
        </div>
        <div class="mb-3">
        <label for="size">Size</label>
        <input type="text" class="form-control form-control-sm" name="size" id="size" value="{{ old('size', $product->size ?? '') }}">
        </div>

        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" rows="3" class="form-control form-control-sm"></textarea>
        </div>
        <div class="mb-3">
            <label for="category_id">Category</label>
            <select name="category_id" class="form-control form-control-sm" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="image">Product Image</label>
            <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
        </div>
        <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Add Product</button>
    </form>
</div>
@endsection
