@extends('admin.layout')

@section('title', 'Product Reviews')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Product Reviews</h4>

    <form method="GET" action="{{ route('admin.reviews.index') }}" class="row g-2 mb-4 align-items-center">
        <div class="col-md-5 position-relative">
            <input type="text" name="product" class="form-control form-control-sm ps-4" placeholder="Search by Product Name..." value="{{ request('product') }}">
            <button type="submit" class="search-icon-btn">
                <i class="bi bi-search"></i>
            </button>
        </div>
        <div class="col-md-3 ms-auto">
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Filter by Year</option>
                @for ($y = 2024; $y <= 2026; $y++)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Reviewed At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reviews as $review)
                    <tr>
                        <td>{{ $review->product_name }}</td>
                        <td class="text-nowrap">{{ $review->customer_name }}</td>
                        <td>{{ $review->rating }} ★</td>
                        <td>{{ $review->comment }}</td>
                        <td>{{ \Carbon\Carbon::parse($review->created_at)->format('F j, Y g:i A') }}</td>
                        <td>
                            <div class="d-flex">
                                <button class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;" data-bs-toggle="modal" data-bs-target="#editReviewModal{{ $review->id }}">
                                    Edit
                                </button>
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>

                            <div class="modal fade" id="editReviewModal{{ $review->id }}" tabindex="-1" aria-labelledby="editReviewModalLabel{{ $review->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('admin.reviews.update', $review->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editReviewModalLabel{{ $review->id }}">Edit Review</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="rating" class="form-label">Rating</label>
                                                    <input type="number" name="rating" value="{{ $review->rating }}" min="1" max="5" class="form-control form-control-sm" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="comment" class="form-label">Comment</label>
                                                    <textarea name="comment" class="form-control form-control-sm" rows="3" required>{{ $review->comment }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Update</button>
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    .search-icon-btn {
        position: absolute;
        top: 50%;
        left: 10px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        padding: 0;
        margin: 0;
        color: #6c757d;
    }
    .search-icon-btn:hover,
    .search-icon-btn:focus {
        background: transparent;
        outline: none;
        box-shadow: none;
        color: #495057;
    }
    .form-control.ps-4 {
        padding-left: 2rem !important;
    }
    .pagination .page-item.active .page-link {
        background-color: #146ca4;
        border-color: #146ca4;
        color: white;
    }
    .pagination .page-link {
        color: #146ca4;
    }
    .pagination .page-link:hover {
        background-color: #e6f0f7;
    }
    .card-title,
    .card-body p {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endsection
