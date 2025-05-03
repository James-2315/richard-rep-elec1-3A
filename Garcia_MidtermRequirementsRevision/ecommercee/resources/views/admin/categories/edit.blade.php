@extends('admin.layout')

@section('title', 'Edit Category')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Edit Category</h4>
    <form action="{{ url('/admin/categories/update/'.$category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <input type="text" name="name" class="form-control form-control-sm" value="{{ $category->name }}" required>
        </div>
        <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Update Category</button>
        <a href="{{ url('/admin/categories') }}" class="btn btn-secondary btn-sm">Cancel</a>
    </form>
</div>
@endsection
