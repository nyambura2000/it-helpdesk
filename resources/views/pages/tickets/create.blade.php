@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')
<div class="min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5 animate-on-scroll">
                    <div class="brand-icon mb-4">
                        <div class="bg-primary rounded-circle p-3 d-inline-flex px-4">
                            <i class="bi bi-ticket-detailed text-white fs-3"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-2">New Support Ticket</h2>
                    <p class="text-muted small">Describe your issue for quick assistance</p>
                </div>

                @auth
                <!-- Form -->
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
                            @csrf

                            <!-- Title -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Subject *</label>
                                <input type="text" name="title"
                                    class="form-control @error('title') is-invalid @enderror" 
                                    value="{{ old('title') }}"
                                    placeholder="Brief summary of the issue" 
                                    required>
                                @error('title')
                                <div class="invalid-feedback d-flex align-items-center">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <!-- Priority & Category -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Priority *</label>
                                    <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                        <option value="">Select priority</option>
                                        <option value="{{ \App\Models\Ticket::PRIORITY_LOW }}" 
                                            {{ old('priority') === \App\Models\Ticket::PRIORITY_LOW ? 'selected' : '' }}>
                                            Low
                                        </option>
                                        <option value="{{ \App\Models\Ticket::PRIORITY_MEDIUM }}" 
                                            {{ old('priority') === \App\Models\Ticket::PRIORITY_MEDIUM ? 'selected' : '' }}>
                                            Medium
                                        </option>
                                        <option value="{{ \App\Models\Ticket::PRIORITY_HIGH }}" 
                                            {{ old('priority') === \App\Models\Ticket::PRIORITY_HIGH ? 'selected' : '' }}>
                                            High
                                        </option>
                                        <option value="{{ \App\Models\Ticket::PRIORITY_CRITICAL }}" 
                                            {{ old('priority') === \App\Models\Ticket::PRIORITY_CRITICAL ? 'selected' : '' }}>
                                            Critical
                                        </option>
                                    </select>
                                    @error('priority')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Category *</label>
                                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                        <option value="">Select category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <div class="invalid-feedback d-flex align-items-center">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Description *</label>
                                <textarea name="description" rows="6"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Describe the issue in detail..."
                                    required>{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback d-flex align-items-center">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <!-- Attachments -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Attachments <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="file" name="attachments[]"
                                    class="form-control @error('attachments.*') is-invalid @enderror" multiple>
                                @error('attachments.*')
                                <div class="invalid-feedback d-flex align-items-center">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                                <div class="form-text">
                                    Max 5 files, 5MB each. Allowed: Images, PDF, DOC, XLS, TXT
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary px-4">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-send me-2"></i>Submit Ticket
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @else
                <!-- Login Required -->
                <div class="card text-center shadow-lg border-0 rounded-3">
                    <div class="card-body py-5">
                        <div class="brand-icon mb-4">
                            <div class="bg-primary rounded-circle p-3 d-inline-flex">
                                <i class="bi bi-shield-lock text-white fs-3"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">Authentication Required</h4>
                        <p class="text-muted mb-4">
                            Please sign in to submit a support ticket.
                        </p>

                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('login') }}" class="btn btn-primary px-4">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">
                                Create Account
                            </a>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection