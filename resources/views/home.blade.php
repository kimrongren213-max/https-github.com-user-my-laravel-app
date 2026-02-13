@extends('layouts.app') 

@section('content')

<div class="bg-pink-50 py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-dark">Welcome to <span style="color: #d63384;">Khmer Beauty</span></h1>
        <p class="lead text-muted">ស្វែងរកផលិតផលសម្រស់ដែលសាកសមសម្រាប់អ្នកនៅទីនេះ</p>
        <a href="{{ route('user.products') }}" class="btn btn-dark btn-lg rounded-pill px-5 mt-3">ទិញឥឡូវនេះ</a>
    </div>
</div>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">✨ ផលិតផលថ្មីៗ</h2>
        <a href="{{ route('user.products') }}" class="text-decoration-none text-danger fw-bold">មើលទាំងអស់ &rarr;</a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach($products as $product)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <div style="height: 250px; overflow: hidden;" class="position-relative">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top w-100 h-100 object-fit-cover" alt="{{ $product->name }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                            No Image
                        </div>
                    @endif
                    
                    @if($product->qty == 0)
                        <span class="position-absolute top-0 end-0 bg-danger text-white px-2 py-1 m-2 rounded small">Out of Stock</span>
                    @elseif($product->qty <= 5)
                        <span class="position-absolute top-0 end-0 bg-warning text-dark px-2 py-1 m-2 rounded small">Low Stock</span>
                    @else
                        <span class="position-absolute top-0 end-0 bg-success text-white px-2 py-1 m-2 rounded small">In Stock</span>
                    @endif
                </div>

                <div class="card-body text-center">
                    <h5 class="card-title fw-bold text-dark text-truncate">{{ $product->name }}</h5>
                    <p class="text-muted small">{{ $product->category->name ?? 'General' }}</p>
                    <h4 class="text-danger fw-bold">${{ number_format($product->sale_price, 2) }}</h4>
                </div>

                <div class="card-footer bg-white border-0 pb-3">
                   
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection