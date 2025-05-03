@extends('admin.layout')

@section('title', 'Edit Customer')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Edit Customer</h4>

    <form action="{{ route('admin.users.customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control form-control-sm" id="name" name="name" value="{{ $customer->name }}" required>
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control form-control-sm" id="email" name="email" value="{{ $customer->email }}" required>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Password (Leave blank to keep current)</label>
            <input type="password" class="form-control form-control-sm" id="password" name="password">
        </div>
        
        <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Update Customer</button>
        
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm me-1 btn-secondary">Cancel</a>
    </form>
</div>
@endsection
