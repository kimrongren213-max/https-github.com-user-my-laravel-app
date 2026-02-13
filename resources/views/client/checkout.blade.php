@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">📦 បញ្ជាក់ការកុម្ម៉ង់ (Checkout)</h2>

    {{-- បង្ហាញ Error ប្រសិនបើមាន --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm border-0 mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">📍 អាសយដ្ឋានដឹកជញ្ជូន</h5>
                <form id="checkout-form" action="{{ route('cart.placeOrder') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted">ឈ្មោះអ្នកទទួល</label>
                        <input type="text" class="form-control bg-light border-0 shadow-none" value="{{ Auth::user()->name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">លេខទូរស័ព្ទ <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control shadow-none @error('phone') is-invalid @enderror" required placeholder="012 345 678" value="{{ Auth::user()->phone ?? old('phone') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">អាសយដ្ឋាន ឬ ទីតាំងច្បាស់លាស់ <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control shadow-none @error('address') is-invalid @enderror" rows="3" required placeholder="ផ្ទះលេខ... ផ្លូវ... សង្កាត់...">{{ old('address') }}</textarea>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3">💳 វិធីសាស្ត្របង់ប្រាក់</h5>
                    <div class="bg-light p-4 rounded-4 border mb-3 text-center">
                        <input type="hidden" name="payment_method" value="manual">
                        <p class="small text-muted mb-3">សូមស្កេន QR Code ខាងក្រោមដើម្បីបង់ប្រាក់ (ឬបង់ពេលទំនិញទៅដល់)៖</p>
                        <img src="{{ asset('images/acleda-qr.png') }}" class="img-fluid rounded-3 shadow-sm mb-2 border" style="max-width: 180px; border: 5px solid #fff !important;">
                        <h6 class="fw-bold mt-2">ACLEDA / KHQR</h6>
                    </div>

                    <button type="submit" id="submit-btn" class="btn btn-dark w-100 rounded-pill py-3 fw-bold mt-3 shadow-sm">
                        ✅ យល់ព្រម កុម្ម៉ង់ទិញឥឡូវនេះ
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-5 mt-4 mt-md-0">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-3 border-bottom pb-2">🛒 សង្ខេបទំនិញ</h5>
                <ul class="list-group list-group-flush mb-3">
                    @foreach($cart as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                        <div class="d-flex align-items-center">
                            @if(isset($item['image']))
                                <img src="{{ asset('storage/'.$item['image']) }}" class="rounded-2 me-3 shadow-sm" style="width: 55px; height: 55px; object-fit: cover;">
                            @endif
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $item['name'] }}</h6>
                                <small class="text-muted">ចំនួន: {{ $item['quantity'] }}</small>
                            </div>
                        </div>
                        <span class="fw-bold text-dark">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="h5 fw-bold mb-0">សរុបរួម</span>
                    <span class="h4 fw-bold text-danger mb-0">${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // លុបកូដ JavaScript ដែលស្មុគស្មាញចេញ ទុកតែការបញ្ជូន Form ធម្មតា
    const form = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('submit-btn');

    form.addEventListener('submit', function() {
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> កំពុងបញ្ជូន...';
        submitBtn.disabled = true;
    });
</script>
@endsection