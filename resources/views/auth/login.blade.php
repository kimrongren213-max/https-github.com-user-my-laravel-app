@extends('layouts.app')

@section('title', 'Login - Khmer Beauty')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header text-center bg-white border-0 pt-4">
                    <h3 class="fw-bold" style="color: #d63384;">🌸 Welcome Back</h3>
                    <p class="text-muted small">ចូលប្រើប្រាស់គណនីរបស់អ្នក</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        
                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill px-3 py-2 border-secondary-subtle" required autofocus>
                            @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control rounded-pill px-3 py-2 border-secondary-subtle" required>
                        </div>

                        {{-- Button --}}
                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-bold shadow-sm">
                            ចូលគណនី (Login)
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="small text-muted">
                            មិនទាន់មានគណនី? 
                            <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: #d63384;">
                                ចុះឈ្មោះទីនេះ
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection