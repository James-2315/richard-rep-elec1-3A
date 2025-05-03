@extends('admin.layout')

@section('title', 'Manage Categories')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Add Category</h4>

    <form action="{{ url('/categories/store') }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-3">
            <input type="text" name="name" class="form-control form-control-sm" placeholder="Category Name" required>
        </div>
        <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Add Category</button>
    </form>

    <h5 class="mt-4 mb-3">Existing Categories</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Created/Updated At</th>
                    <th style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($category->updated_at)->format('M d, Y h:i A') }}</td>
                    <td>
                        <div class="d-flex">
                            <a href="{{ url('/admin/categories/edit/'.$category->id) }}" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">
                                Edit
                            </a>

                            <form action="{{ url('/admin/categories/delete/'.$category->id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-muted text-center">No categories found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
