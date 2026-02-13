@extends('layouts.app')

@section('title', 'All Products')

@section('content')
<div class="container py-5">
    
    {{-- Header --}}
    <div class="text-center mb-5 animate-fade-in">
        <h2 class="fw-bold display-6" style="color: #d63384; font-family: 'Playfair Display', serif;">
            🛍️ ផលិតផលទាំងអស់
        </h2>
        <div class="mx-auto mt-2" style="width: 60px; height: 3px; background-color: #ff9a9e;"></div>
    </div>

    {{-- Product Grid --}}
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse($products as $product)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                    
                    {{-- Image Section --}}
                    <div style="height: 250px; overflow: hidden; position: relative;">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top w-100 h-100 object-fit-cover transition-img" 
                                 alt="{{ $product->name }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif
                        
                        {{-- New Badge (បង្ហាញតែផលិតផល ៤ ដំបូង) --}}
                        @if($loop->iteration <= 4)
                            <span class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 m-2 rounded-pill small fw-bold shadow-sm">
                                New
                            </span>
                        @endif
                    </div>

                    {{-- Body Section --}}
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark text-truncate">{{ $product->name }}</h5>
                        <p class="text-muted small mb-2">{{ $product->category->name ?? 'General' }}</p>
                        
                        <div class="mt-auto">
                            <h4 class="text-danger fw-bold mb-3">
                                ${{ number_format($product->sale_price ?? $product->price, 2) }}
                            </h4>
                        </div>
                    </div>

                    {{-- Footer Section (Logic Login vs Add to Cart) --}}
                    <div class="card-footer bg-white border-0 pb-4 pt-0 px-4">
                        @auth
                            {{-- បើ Login ហើយ បង្ហាញប៊ូតុង Add to Cart --}}
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-dark w-100 rounded-pill">Add to Cart</button>
                            </form>
                        @else
                            {{-- បើមិនទាន់ Login បង្ហាញប៊ូតុង Login (User) --}}
                            {{-- route('login') ឥឡូវនេះចង្អុលទៅ User Login --}}
                            <a href="{{ route('login') }}" class="btn btn-outline-dark w-100 rounded-pill">
                                Login to Buy
                            </a>
                        @endauth
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="display-1 text-muted opacity-25 mb-3">📦</div>
                <h3 class="text-secondary">មិនទាន់មានផលិតផលទេ</h3>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links() }}
    </div>
</div>

<style>
    /* CSS Styles */
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .transition-img {
        transition: transform 0.5s ease;
    }
    .hover-card:hover .transition-img {
        transform: scale(1.05);
    }
    .btn-hover {
        transition: all 0.2s;
    }
    .btn-hover:hover {
        transform: scale(1.02);
    }
    .animate-fade-in {
        animation: fadeIn 0.8s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection