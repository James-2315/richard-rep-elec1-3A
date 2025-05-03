@extends('admin.layout')

@section('title', 'Customers')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Registered Customers</h4>

    <div class="row">
        @forelse($customers as $customer)
        <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm p-2">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=0D8ABC&color=fff&size=256" class="card-img-top rounded-circle mx-auto mt-2" style="width: 100px; height: 100px; object-fit: cover;" alt="Profile">
                <div class="card-body text-center p-2 d-flex flex-column">
                    <h6 class="mb-1">{{ $customer->name }}</h6>
                    <p class="small text-muted mb-1">User ID: {{ $customer->id }}</p>
                    <p class="small text-muted mb-2">{{ $customer->email }}</p>
                    <p class="text-muted small mb-2">
                        Registered: {{ \Carbon\Carbon::parse($customer->created_at)->format('M d, Y h:i A') }}
                    </p>

                    <div class="mt-auto d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.users.customers.edit', $customer->id) }}" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Edit</a>
                        <form action="{{ url('admin/users/delete', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <p class="text-center">No customers found.</p>
        @endforelse
    </div>
</div>
@endsection
