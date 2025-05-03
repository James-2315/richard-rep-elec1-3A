@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Edit Product</h4>

    <form action="{{ url('/products/update/'.$product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <select name="category_id" class="form-control form-control-sm" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <input type="text" name="name" class="form-control form-control-sm" value="{{ $product->name }}" required>
        </div>
        <div class="mb-3">
            <input type="number" name="price" class="form-control form-control-sm" value="{{ $product->price }}" required>
        </div>
        <div class="mb-3">
            <input type="number" name="quantity" class="form-control form-control-sm" value="{{ $product->quantity }}" required>
        </div>
        <div class="mb-3">
            <input type="text" class="form-control" name="size" id="size" value="{{ old('size', $product->size ?? '') }}">
        </div>
        <div class="mb-3">
            <textarea name="description" class="form-control form-control-sm" required>{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="image">Change Product Image</label>
            <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
        </div>
        @if($product->image)
            <div class="mb-3">
                <p>Current Image:</p>
                <img src="{{ asset('storage/' . $product->image) }}" width="100" alt="Product Image">
            </div>
        @endif
        <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Update Product</button>
        <a href="{{ url('/admin/products') }}" class="btn btn-secondary btn-sm">Cancel</a>
    </form>
</div>
@endsection
