@extends('user.layouts')

@section('title', 'User Homepage')

@section('content')
<style>
    .card {
        border-radius: 12px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        height: 100%;
        transition: transform 0.2s ease;
        font-size: 0.85rem;
    }

    .card:hover {
        transform: scale(1.02);
    }

    .card-img-top {
        height: 130px;
        object-fit: cover;
        border-radius: 10px;
    }

    .product-title,
    .card-body p {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 600;
        height: 1.5em;
    }

    .price {
        color: #146ca4;
        font-weight: normal;
        height: 1.3em;
    }

    .category {
        font-size: 0.75rem;
        color: #6c757d;
        height: 1.3em;
    }

    .description {
        font-size: 0.75rem;
        color: #6c757d;
        white-space: normal;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        height: 2.6em;
        overflow: hidden;
    }

    .stock {
        font-size: 0.75rem;
        color: #6c757d;
    }

    .btn-add {
        font-size: 0.8rem;
        padding: 0.4rem 1rem;
    }

    .form-select, .form-control {
        font-size: 0.85rem;
    }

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

    .card-link {
        color: inherit;
        text-decoration: none;
    }

    .card-link:hover {
        text-decoration: none;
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
</style>

<div class="container py-4">
    <h4 class="text-center mb-4">Available Products</h4><br>
    <form method="GET" action="{{ route('user.homepage') }}" class="row g-2 mb-4 align-items-center">
        <div class="col-md-6 position-relative">
            <input type="text" name="search" class="form-control form-control-sm ps-4"
                   placeholder="Search by Product Name" value="{{ request('search') }}">
            <button type="submit" class="search-icon-btn">
                <i class="bi bi-search"></i>
            </button>
        </div>
        <div class="col-md-3 ms-auto">
            <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="row">
        @forelse ($products as $product)
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="{{ route('user.product.show', $product->id) }}" class="card-link">
                    <div class="card p-2 h-100">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No image">
                        @endif
                        <div class="card-body d-flex flex-column">
                        <div class="product-title mb-1">{{ $product->name }}</div>
                        <div class="price mb-1">₱{{ number_format($product->price, 2) }}</div>
                        <div class="category mb-1">{{ $product->category_name ?? 'Uncategorized' }}</div>
                        <div class="description mb-2">{{ Str::limit($product->description, 60) }}</div>
                        <br>
                        @php
                            $rating = DB::table('reviews')
                                ->where('product_id', $product->id)
                                ->avg('rating');
                            $rating = round($rating);

                            $sold = DB::table('orders')
                                ->where('product_id', $product->id)
                                ->sum('quantity');
                        @endphp

                        <div class="stock mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <div>
                                Sold: {{ $sold }} 
                            </div>
                            <div>
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
                                @endfor
                                ({{ $product->quantity }})
                            </div>
                        </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center text-muted">No products found.</div>
        @endforelse
    </div>

    @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="d-flex justify-content-center mt-4">
            {{ $products->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
