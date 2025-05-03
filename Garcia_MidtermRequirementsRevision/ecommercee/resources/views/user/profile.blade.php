@extends('user.layouts')

@section('title', 'Edit Profile')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Edit My Profile</h4>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('user.profile.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control form-control-sm" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control form-control-sm" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password <small class="text-muted">(Leave blank to keep current)</small></label>
            <input type="password" class="form-control form-control-sm" id="password" name="password">
        </div>

        <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Update Profile</button>
    </form>
</div>
@endsection
