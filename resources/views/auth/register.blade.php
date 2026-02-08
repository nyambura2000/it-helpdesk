@extends('layouts.app')

@section('title', 'Create Account')

@section('content')
    <div class="min-vh-100 d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4 animate-on-scroll">
                    <!-- Header -->
                    <div class="text-center mb-3">
                        <h2 class="fw-bold mb-2">Create Account</h2>
                        <p class="text-muted small">Get started in seconds</p>
                    </div>

                    <!-- Form -->
                    <div class="glass rounded-3 p-4 shadow-lg">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Full Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ old('name') }}" placeholder="John Doe" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" placeholder="you@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Password</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        name="password" id="password" placeholder="••••••••" required>
                                    <button type="button"
                                        class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-2"
                                        id="togglePass">
                                        <i class="bi bi-eye text-muted"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Confirm Password</label>
                                <input type="password" class="form-control" name="password_confirmation"
                                    placeholder="••••••••" required>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold hover-lift mb-3">
                                Create Account
                            </button>

                            <!-- Divider -->
                            <div class="text-center my-3 small text-muted">or</div>

                            <!-- Login Link -->
                            <div class="text-center">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 py-2 hover-lift">
                                    Sign In Instead
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection