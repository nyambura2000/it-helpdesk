@extends('layouts.app')

@section('title', 'Edit Ticket')

@section('content')
<div class="min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <div class="brand-icon mb-4">
                        <div class="bg-primary rounded-circle p-3 d-inline-flex px-4">
                            <i class="bi bi-pencil-square text-white fs-3"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-2">Edit Ticket</h2>
                    <p class="text-muted small">Update your support request details</p>

                    <!-- Ticket ID -->
                    <div class="mt-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                            <i class="bi bi-ticket me-1"></i> {{ $ticket->ticket_number }}
                        </span>
                    </div>
                </div>

                <!-- Form -->
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                            @csrf
                            @method('PUT')

                            <!-- Title -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Subject *</label>
                                <input type="text" name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $ticket->title) }}" 
                                    required>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Priority & Category -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Priority *</label>
                                    <select name="priority" class="form-select" required>
                                        @foreach([
                                            \App\Models\Ticket::PRIORITY_LOW,
                                            \App\Models\Ticket::PRIORITY_MEDIUM,
                                            \App\Models\Ticket::PRIORITY_HIGH,
                                            \App\Models\Ticket::PRIORITY_CRITICAL
                                        ] as $priority)
                                        <option value="{{ $priority }}" 
                                            @selected($ticket->priority === $priority)>
                                            {{ ucfirst($priority) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Category *</label>
                                    <select name="category_id" class="form-select" required>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            @selected($ticket->category_id == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Description *</label>
                                <textarea name="description" rows="6" class="form-control" required>
                                    {{ old('description', $ticket->description) }}
                                </textarea>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                                <a href="{{ route('tickets.show', $ticket) }}" 
                                    class="btn btn-outline-secondary px-4">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle me-2"></i>Update Ticket
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection