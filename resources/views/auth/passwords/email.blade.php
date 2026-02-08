@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
    <div class="min-vh-100 d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4 animate-on-scroll">
                    <!-- Header -->
                    <div class="text-center mb-3">
                        <h2 class="fw-bold mb-2">Reset Password</h2>
                        <p class="text-muted small">Enter your email to continue</p>
                    </div>

                    <!-- Form -->
                    <div class="glass rounded-3 p-4 shadow-lg">
                        @if (session('status'))
                            <div class="alert alert-success small">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                    placeholder="you@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold hover-lift">
                                Send Reset Link
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="small text-primary text-decoration-none">
                                Back to login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection