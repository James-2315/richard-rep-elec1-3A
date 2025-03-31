@extends('ecommerce.layout')

@section('title', 'Add Category')

@section('content')
    <h2>Add Category</h2>

    <form action="{{ url('/categories/store') }}" method="POST">
        @csrf
        <div class="mb-2">
            <input type="text" name="name" class="form-control" placeholder="Category Name" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Category</button>
    </form>

    <h3 class="mt-4">Existing Categories</h3>
    <ul class="list-group">
        @foreach($categories as $category)
            <li class="list-group-item">{{ $category->name }}</li>
        @endforeach
    </ul>
@endsection
