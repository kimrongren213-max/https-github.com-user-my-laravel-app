@extends('layouts.app')

@section('title', 'My Shopping Cart')

@section('content')
<div class="bg-light py-5">
    <div class="container">
        
        <h2 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">
            🛒 កន្ត្រកទំនិញរបស់អ្នក
        </h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('cart') && count(session('cart')) > 0)
        <div class="row">
            {{-- Left Side: Cart Items --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 bg-white">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3 px-4">ផលិតផល</th>
                                    <th class="py-3 px-4">តម្លៃ</th>
                                    <th class="py-3 px-4">ចំនួន</th>
                                    <th class="py-3 px-4 text-end">សរុប</th>
                                    <th class="py-3 px-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(session('cart') as $id => $details)
                                <tr data-id="{{ $id }}">
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $details['image'] ? asset('storage/'.$details['image']) : 'https://placehold.co/100' }}" 
                                                 class="rounded-3 object-fit-cover me-3" 
                                                 style="width: 70px; height: 70px;">
                                            <div>
                                                <h6 class="fw-bold mb-1">{{ $details['name'] }}</h6>
                                                <small class="text-muted">Code: #{{ $id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 text-muted">${{ number_format($details['price'], 2) }}</td>
                                    <td class="px-4" style="width: 150px;">
                                        <input type="number" value="{{ $details['quantity'] }}" min="1" 
                                               class="form-control text-center quantity update-cart rounded-pill border-secondary" />
                                    </td>
                                    <td class="px-4 text-end fw-bold text-danger">
                                        ${{ number_format($details['price'] * $details['quantity'], 2) }}
                                    </td>
                                    <td class="px-4 text-end">
                                        <button class="btn btn-sm btn-outline-danger remove-from-cart rounded-circle" style="width: 32px; height: 32px; padding: 0;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <a href="{{ route('user.products') }}" class="btn btn-outline-dark rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> ទិញបន្ថែម
                </a>
            </div>

            {{-- Right Side: Summary --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">សរុបការកុម្ម៉ង់</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">តម្លៃសរុប (Subtotal)</span>
                            <span class="fw-bold">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted">ពន្ធ (Tax)</span>
                            <span class="fw-bold">$0.00</span>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold">សរុបរួម</span>
                            <span class="h4 fw-bold text-danger">${{ number_format($total, 2) }}</span>
                        </div>

                        <a href="{{ route('checkout') }}" class="btn btn-dark w-100 py-3 rounded-pill fw-bold shadow-lg">
                            Proceed to Checkout <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @else
            {{-- Empty Cart State --}}
            <div class="text-center py-5">
                <div class="mb-4 text-muted opacity-25" style="font-size: 5rem;">🛒</div>
                <h3 class="fw-bold text-secondary">កន្ត្រករបស់អ្នកទទេ!</h3>
                <p class="text-muted mb-4">អ្នកមិនទាន់បានដាក់ទំនិញចូលក្នុងកន្ត្រកនៅឡើយទេ។</p>
                <a href="{{ route('user.products') }}" class="btn btn-dark rounded-pill px-5 py-3">
                    ទៅទិញទំនិញឥឡូវនេះ
                </a>
            </div>
        @endif
    </div>
</div>

{{-- jQuery Script for AJAX Update/Remove --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
  
    // Update Quantity
    $(".update-cart").change(function (e) {
        e.preventDefault();
        var ele = $(this);
        $.ajax({
            url: '{{ route('cart.update') }}',
            method: "patch",
            data: {
                _token: '{{ csrf_token() }}', 
                id: ele.parents("tr").attr("data-id"), 
                quantity: ele.val()
            },
            success: function (response) {
               window.location.reload();
            }
        });
    });
  
    // Remove Item
    $(".remove-from-cart").click(function (e) {
        e.preventDefault();
        var ele = $(this);
        if(confirm("តើអ្នកពិតជាចង់លុបមុខទំនិញនេះមែនទេ?")) {
            $.ajax({
                url: '{{ route('cart.remove') }}',
                method: "DELETE",
                data: {
                    _token: '{{ csrf_token() }}', 
                    id: ele.parents("tr").attr("data-id")
                },
                success: function (response) {
                    window.location.reload();
                }
            });
        }
    });
  
</script>
@endsection