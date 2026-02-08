@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
    <div class="min-vh-100 d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4 animate-on-scroll">
                    <!-- Header -->
                    <div class="text-center mb-3">
                        <h2 class="fw-bold mb-2">Verify Email</h2>
                        <p class="text-muted small">Check your inbox</p>
                    </div>

                    <!-- Card -->
                    <div class="glass rounded-3 p-4 shadow-lg text-center">
                        @if (session('resent'))
                            <div class="alert alert-success small">
                                Verification link resent.
                            </div>
                        @endif

                        <p class="text-muted small mb-4">
                            We sent a verification link to:
                        </p>

                        <div class="bg-primary-subtle rounded-2 p-3 mb-4">
                            <code class="text-dark">{{ auth()->user()->email }}</code>
                        </div>

                        <p class="text-muted small mb-4">
                            Click the link in the email to continue.
                        </p>

                        <form method="POST" action="{{ route('verification.resend') }}" class="mb-3">
                            @csrf
                            <button class="btn btn-primary w-100 py-2 hover-lift">
                                Resend Email
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-primary w-100 py-2 hover-lift">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection