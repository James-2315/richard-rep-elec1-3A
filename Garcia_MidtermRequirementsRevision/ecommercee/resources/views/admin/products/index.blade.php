@extends('admin.layout')

@section('title', 'Products')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Product Management</h4>

    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 mb-4 align-items-center">
        <div class="col-md-5 position-relative">
            <input type="text" name="search" class="form-control form-control-sm ps-4" placeholder="Search by Product Name" value="{{ request('search') }}">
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
        <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm p-2" style="font-size: 0.85rem;">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" style="height: 130px; object-fit: cover;" alt="{{ $product->name }}">
                @else
                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" style="height: 130px; object-fit: cover;" alt="No image">
                @endif

                <div class="card-body p-2 d-flex flex-column">
                    <h6 class="card-title mb-1" style="font-size: 1rem;">{{ $product->name }}</h6>
                    <p class="mb-1" style="color: #146ca4;">₱{{ number_format($product->price, 2) }}</p>
                    <p class="mb-1 text-muted small">{{ $product->category_name ?? 'Uncategorized' }}</p>
                    <p class="text-muted small">{{ Str::limit($product->description, 60) }}</p>

                    @php
                            $rating = DB::table('reviews')
                                ->where('product_id', $product->id)
                                ->avg('rating');
                            $rating = round($rating);

                            $sold = DB::table('orders')
                                ->where('product_id', $product->id)
                                ->sum('quantity');
                        @endphp

                        <div class="stock mt-auto pt-2 d-flex justify-content-between align-items-center text-muted small">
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


                    <div class="mt-auto pt-2 border-top small text-muted">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div>{{ \Carbon\Carbon::parse($product->created_at)->format('M d, Y') }}<br>
                                <div class="text-muted">{{ \Carbon\Carbon::parse($product->created_at)->format('h:i A') }}</div>
                                </div>

                            </div>
                            <div class="text-end mt-1">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="box-shadow: none;">Delete</button> 
                                </form>
                            </div>
                        </div>
                    </div>
                </div> 
            </div> 
        </div>
        @empty
            <p class="text-muted">No products found.</p>
        @endforelse
    </div>

    @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="d-flex justify-content-center mt-4">
        <div>
            {{ $products->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif

    <div class="text-end mb-3 mt-4">
        <button class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;" onclick="document.getElementById('addForm').classList.toggle('d-none')">+ Add Product</button>
    </div>

    <div id="addForm" class="card p-3 d-none mb-4">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name">Product Name</label>
            <input type="text" name="name" class="form-control form-control-sm" required>
        </div>

        <div class="mb-3">
            <label for="price">Price</label>
            <input type="number" name="price" class="form-control form-control-sm" required>
        </div>

        <div class="mb-3">
            <label for="quantity">Quantity</label>
            <input type="number" name="quantity" class="form-control form-control-sm" required>
        </div>

        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" rows="3" class="form-control form-control-sm"></textarea>
        </div>

        <div class="mb-3">
            <label for="category_id">Category</label>
            <select name="category_id" id="categorySelect" class="form-control form-control-sm" required>
                <option value="">Select category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" data-name="{{ strtolower($category->name) }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="size">Size</label>
            <select name="size" id="sizeSelect" class="form-control form-control-sm" required>
                <option value="">Select size</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="image">Product Image</label>
            <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
        </div>

        <button type="submit" class="btn btn-sm me-1" style="background-color: #146ca4; color: white; box-shadow: none;">Add Product</button>
    </form>
</div>

<script>
    const categorySelect = document.getElementById('categorySelect');
    const sizeSelect = document.getElementById('sizeSelect');

    const sizeOptions = {
        shoes: ['37', '38', '39', '40'],
        clothes: ['Small', 'Medium', 'Large', 'XL']
    };

    categorySelect.addEventListener('change', function () {
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const categoryName = selectedOption.getAttribute('data-name');

        sizeSelect.innerHTML = '<option value="">Select size</option>'; 

        if (categoryName.includes('shoe')) {
            sizeOptions.shoes.forEach(size => {
                const option = document.createElement('option');
                option.value = size;
                option.text = size;
                sizeSelect.appendChild(option);
            });
        } else if (categoryName.includes('clothe') || categoryName.includes('shirt') || categoryName.includes('top')) {
            sizeOptions.clothes.forEach(size => {
                const option = document.createElement('option');
                option.value = size;
                option.text = size;
                sizeSelect.appendChild(option);
            });
        }
    });
</script>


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

    .card-title {
        height: 1.5em; 
    }

    .card-body p.mb-1:nth-of-type(2) { 
        height: 1.3em;
    }

    .card-body p.mb-1:nth-of-type(1) { 
        height: 1.3em;
    }

    .card-body p.text-muted.small:last-of-type { 
        height: 2.6em;
        white-space: normal;
        display: -webkit-box;
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical;
    }

</style>

@endsection
