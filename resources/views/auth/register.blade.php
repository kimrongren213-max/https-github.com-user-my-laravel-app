@extends('layouts.app')

@section('title', 'Register - Khmer Beauty')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header text-center bg-white border-0 pt-4">
                    <h3 class="fw-bold" style="color: #d63384;">✨ Create Account</h3>
                    <p class="text-muted small">ចុះឈ្មោះដើម្បីក្លាយជាសមាជិក</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf
                        
                        {{-- Name --}}
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3 py-2" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control rounded-pill px-3 py-2" required>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill px-3 py-2" required>
                            @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        {{-- Password --}}
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label text-muted small fw-bold">Password</label>
                                <input type="password" name="password" class="form-control rounded-pill px-3 py-2" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control rounded-pill px-3 py-2" required>
                            </div>
                             @error('password') <span class="text-danger small ms-2">{{ $message }}</span> @enderror
                        </div>

                        {{-- Button --}}
                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-bold shadow-sm">
                            ចុះឈ្មោះ (Register)
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="small text-muted">
                            មានគណនីរួចហើយ? 
                            <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: #d63384;">
                                ចូលគណនីទីនេះ
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection