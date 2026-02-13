@extends('layouts.app')

@section('title', 'Special Offers - Khmer Beauty')

@section('content')
<div class="bg-light py-5" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">
    <div class="container">
        
        {{-- Header Section --}}
        <div class="text-center mb-5 animate-fade-in">
            <h1 class="fw-bold display-5 mb-3" style="color: #d63384; font-family: 'Playfair Display', serif;">
                🎁 Special Promotions
            </h1>
            <div class="mx-auto mb-3" style="width: 100px; height: 3px; background-color: #ff9a9e;"></div>
            <p class="text-muted lead fs-6">
                កុំឱ្យឱកាសល្អកន្លងផុតទៅ! ទិញផលិតផលដែលអ្នកពេញចិត្តក្នុងតម្លៃពិសេស។
            </p>
        </div>

        {{-- Promotions Grid --}}
        <div class="row g-4 justify-content-center">
            @forelse($promotions as $promo)
            <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
                <div class="card border-0 shadow-sm w-100 overflow-hidden hover-card rounded-4">
                    
                    {{-- Decorative Top Bar --}}
                    <div style="height: 8px; background: linear-gradient(90deg, #ff9a9e, #d63384);"></div>
                    
                    {{-- Promotion Image --}}
                    <div style="height: 200px; overflow: hidden; background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%); position: relative;">
                        @if($promo->image)
                            <img src="{{ asset('storage/' . $promo->image) }}" alt="{{ $promo->name }}" 
                                 class="w-100 h-100 object-cover" style="object-fit: cover;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                <div class="text-center">
                                    <i class="bi bi-image" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-2 mb-0 opacity-50">No Image</p>
                                </div>
                            </div>
                        @endif
                        
                        {{-- Discount Badge Overlay --}}
                        <div class="position-absolute" style="top: 10px; right: 10px; width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #d63384, #ff9a9e); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(214, 51, 132, 0.4);">
                            <div class="text-center text-white">
                                <h3 class="fw-bold mb-0" style="font-size: 1.2rem;">
                                    @if($promo->type == 'percent')
                                        {{ floatval($promo->discount) }}%
                                    @else
                                        ${{ number_format($promo->discount, 2) }}
                                    @endif
                                </h3>
                                <small class="fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">OFF</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 text-center d-flex flex-column">
                        
                        {{-- Badge --}}
                        <div class="mb-3">
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-bold border border-danger border-opacity-25">
                                🔥 HOT DEAL
                            </span>
                        </div>

                        {{-- Title --}}
                        <h3 class="fw-bold text-dark mb-4 text-uppercase fs-5">{{ $promo->name }}</h3>

                        {{-- Date Info --}}
                        <div class="bg-light rounded-3 p-3 mb-4 text-muted small">
                            <div class="d-flex justify-content-between mb-1 border-bottom pb-1">
                                <span><i class="bi bi-calendar-check me-1 text-success"></i> Start:</span>
                                <span class="fw-bold text-dark">
                                    {{ $promo->start_date ? \Carbon\Carbon::parse($promo->start_date)->format('d M Y') : 'N/A' }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between pt-1">
                                <span><i class="bi bi-calendar-x me-1 text-danger"></i> End:</span>
                                <span class="fw-bold text-dark">
                                    {{ $promo->end_date ? \Carbon\Carbon::parse($promo->end_date)->format('d M Y') : 'N/A' }}
                                </span>
                            </div>
                        </div>

                        {{-- Action Button --}}
                        <a href="{{ route('user.products') }}" class="btn btn-dark w-100 rounded-pill py-2 fw-bold shadow-sm btn-shop">
                            ទិញឥឡូវនេះ <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="mb-3 display-1 text-muted opacity-25">🛍️</div>
                <h3 class="text-secondary fw-bold">មិនទាន់មានកម្មវិធីប្រូម៉ូសិនទេ</h3>
                <p class="text-muted">សូមអធ្យាស្រ័យ! សូមរង់ចាំឱកាសក្រោយ។</p>
                <a href="{{ route('user.products') }}" class="btn btn-outline-dark rounded-pill mt-3">
                    មើលផលិតផលផ្សេងទៀត
                </a>
            </div>
            @endforelse
        </div>

    </div>
</div>

<style>
    /* Card Hover Effect */
    .hover-card {
        transition: all 0.3s ease-in-out;
        background: white;
    }
    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(214, 51, 132, 0.15) !important;
    }

    /* Button Hover Effect */
    .btn-shop {
        transition: transform 0.2s;
        background: linear-gradient(45deg, #212529, #343a40);
        border: none;
    }
    .btn-shop:hover {
        transform: scale(1.02);
        background: linear-gradient(45deg, #d63384, #ff9a9e);
        box-shadow: 0 5px 15px rgba(214, 51, 132, 0.4);
    }

    /* Fade In Animation */
    .animate-fade-in {
        animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection