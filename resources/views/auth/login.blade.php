@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
    <div class="min-vh-100 d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4 animate-on-scroll">
                    <!-- Header -->
                    <div class="text-center mb-3">
                        <h2 class="fw-bold mb-2">Welcome Back</h2>
                        <p class="text-muted small">Sign in to continue</p>
                    </div>

                    <!-- Form -->
                    <div class="glass rounded-3 p-4 shadow-lg">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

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

                            <!-- Options -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label small" for="remember">Remember me</label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold hover-lift">
                                Sign In
                            </button>

                            <!-- Divider -->
                            <div class="text-center my-3 small text-muted">or</div>

                            <!-- Register Link -->
                            <div class="text-center">
                                <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 py-2 hover-lift">
                                    Create Account
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Password toggle
            const togglePass = document.getElementById('togglePass');
            const passwordInput = document.getElementById('password');

            if (togglePass && passwordInput) {
                togglePass.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.innerHTML = type === 'password' ?
                        '<i class="bi bi-eye text-muted"></i>' :
                        '<i class="bi bi-eye-slash text-muted"></i>';
                });
            }
        });
    </script>
@endpush