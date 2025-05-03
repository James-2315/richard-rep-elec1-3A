@extends('user.layouts')

@section('title', $product->name)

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

    .card-body {
        font-size: 0.85rem;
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

    .card-link {
        color: inherit;
        text-decoration: none;
    }

    .card-link:hover {
        text-decoration: none;
    }
</style>

<div class="container py-4">
    <div class="d-flex align-items-center mb-3">
        <a href="{{ url()->previous() }}" class="text-dark me-2 text-decoration-none d-flex align-items-center">
            <i class="bi bi-arrow-left"></i> <span class="ms-1">Back</span>
        </a>
        <nav aria-label="breadcrumb" class="ms-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('user.homepage') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">{{ $product->category_name ?? 'Category' }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-md-5">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;" alt="{{ $product->name }}">
            @else
                <img src="https://via.placeholder.com/400x300?text=No+Image" class="img-fluid rounded" alt="No image">
            @endif
        </div>

        <div class="col-md-7">
            <h3 class="mb-3">{{ $product->name }}</h3>
            <h4 class="mb-2" style="color: #146ca4;">₱{{ number_format($product->price, 2) }}</h4>

            <p class="mb-3"><strong>Category:</strong> {{ $product->category_name ?? 'Uncategorized' }}</p>

            @if($product->size)
                <p class="mb-3"><strong>Size:</strong> {{ $product->size }}</p>
            @else
                <p class="mb-3"><strong>Size:</strong> Not specified</p>
            @endif

            @php
                $rating = DB::table('reviews')->where('product_id', $product->id)->avg('rating');
                $rating = round($rating);
            @endphp

            <div class="mb-3">
                <label for="shared_quantity" class="form-label fw-bold">Quantity:</label>
                <input type="number" id="shared_quantity" name="quantity" value="1" min="1" max="{{ $product->quantity }}" class="form-control w-25 d-inline-block me-2">
                <span class="text-muted">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= $rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
                    @endfor
                    ({{ $product->quantity }})
                </span>
            </div>

            <div class="d-flex mb-4">
                <form id="cartForm" action="{{ route('user.cart.add', $product->id) }}" method="POST" class="me-2">
                    @csrf
                    <input type="hidden" name="quantity" id="cart_quantity" value="1">
                    <input type="hidden" name="size" value="{{ $product->size }}">
                    <button type="submit" class="btn btn-sm" style="background-color: #189de4; color: white;">Add to Cart</button>
                </form>

                <form id="buyForm" action="{{ route('user.buy.now') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" id="buy_quantity" value="1">
                    <input type="hidden" name="size" value="{{ $product->size }}">
                    <button type="submit" class="btn btn-sm" style="background-color: #146ca4; color: white;">Buy Now</button>
                </form>
            </div>

            <p class="mb-3"><strong>Product Details:</strong><br>{{ $product->description }}</p>
        </div>
    </div>

    <hr class="my-4">

    <h5 class="mb-3">Customer Reviews</h5>
    @php
        $reviews = DB::table('reviews')->where('product_id', $product->id)->latest()->get();
    @endphp

    @forelse($reviews as $review)
        <div class="border p-3 mb-2 rounded">
            <strong>Rating:</strong>    
            @for ($i = 1; $i <= 5; $i++)
                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
            @endfor
            <br>
            <strong>Comment:</strong> {{ $review->comment ?? 'No comment.' }}<br>
            <small class="text-muted">{{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }}</small>

            @if(session('user_id') === $review->customer_id)
                <form action="{{ route('user.review.delete', $review->id) }}" method="POST" class="mt-1">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            @endif
        </div>
    @empty
        <p>No reviews yet. Be the first to leave one!</p>
    @endforelse

    @php
        $userHasBought = DB::table('orders')
            ->where('customer_id', session('user_id'))
            ->where('status', 'completed')
            ->where('product_id', $product->id)
            ->exists();
    @endphp

    @if($userHasBought)
        <h5 class="mb-3">Add Your Review</h5>
        <form action="{{ route('user.review.add') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div class="form-group">
                <label for="rating">Rating</label>
                <select name="rating" class="form-control" required>
                    <option value="">Select stars</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                    @endfor
                </select>
            </div>

            <div class="form-group mt-2">
                <label for="comment">Comment</label>
                <textarea name="comment" rows="3" class="form-control" placeholder="Write your thoughts..."></textarea>
            </div>

            <button type="submit" class="btn btn-sm mt-2" style="background-color: #146ca4; color: white;">Submit Review</button>
        </form>
    @endif

    <hr class="my-4">

    <h5 class="mb-3">Recommended Products</h5>
    <div class="row">
        @forelse ($recommended as $rec)
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="{{ route('user.product.show', $rec->id) }}" class="card-link">
                    <div class="card p-2 h-100">
                        @if ($rec->image)
                            <img src="{{ asset('storage/' . $rec->image) }}" class="card-img-top" alt="{{ $rec->name }}">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No image">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="product-title mb-1">{{ $rec->name }}</div>
                            <div class="price mb-1">₱{{ number_format($rec->price, 2) }}</div>
                            <div class="category mb-1">{{ $rec->category_name ?? 'Uncategorized' }}</div>
                            <div class="description mb-2">{{ Str::limit($rec->description, 60) }}</div>

                            @php
                                $rating = DB::table('reviews')->where('product_id', $rec->id)->avg('rating');
                                $rating = round($rating);
                                $sold = DB::table('orders')->where('product_id', $rec->id)->sum('quantity');
                            @endphp

                            <div class="stock mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <div>Sold: {{ $sold }}</div>
                                <div>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
                                    @endfor
                                    ({{ $rec->quantity }})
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

<script>
    document.getElementById('shared_quantity').addEventListener('input', function () {
        document.getElementById('cart_quantity').value = this.value;
        document.getElementById('buy_quantity').value = this.value;
    });
</script>
@endsection
