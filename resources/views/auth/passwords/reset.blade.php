@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
    <div class="min-vh-100 d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4 animate-on-scroll">
                    <!-- Header -->
                    <div class="text-center mb-3">
                        <h2 class="fw-bold mb-2">New Password</h2>
                        <p class="text-muted small">Choose a secure password</p>
                    </div>

                    <!-- Form -->
                    <div class="glass rounded-3 p-4 shadow-lg">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">

                            <!-- Email -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ $email ?? old('email') }}"
                                    required>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">New Password</label>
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

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold hover-lift">
                                Reset Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection