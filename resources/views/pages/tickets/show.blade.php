@extends('layouts.app')

@section('title', 'Ticket Details')

@section('content')
<div class="min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Ticket Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1 text-capitalize">{{ $ticket->title }}</h2>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-secondary px-3 py-1 rounded-pill">
                                <i class="bi bi-ticket me-1"></i>{{ $ticket->ticket_number }}
                            </span>
                            <span class="text-muted small">
                                <i class="bi bi-clock me-1"></i>
                                {{ $ticket->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        @can('update', $ticket)
                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        @endcan
                        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="row">
                    <!-- Left Column: Ticket Info -->
                    <div class="col-lg-4 mb-4">
                        <!-- Status Card -->
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6 class="card-title fw-semibold mb-3">
                                    <i class="bi bi-info-circle me-2"></i>Ticket Status
                                </h6>
                                
                                <!-- Status Badge -->
                                <div class="mb-3">
                                    @php
                                        $statusColors = [
                                            'open' => 'bg-primary',
                                            'assigned' => 'bg-info',
                                            'in_progress' => 'bg-warning',
                                            'resolved' => 'bg-success',
                                            'closed' => 'bg-secondary'
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusColors[$ticket->status] ?? 'bg-secondary' }} px-3 py-2 rounded-pill fs-6">
                                        {{ $ticket->formatted_status }}
                                    </span>
                                </div>

                                <!-- Status Update Form (for authorized users) -->
                                @can('updateStatus', $ticket)
                                <form method="POST" action="{{ route('tickets.status.update', $ticket) }}" class="mt-3">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Update Status</label>
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach([
                                                \App\Models\Ticket::STATUS_OPEN,
                                                \App\Models\Ticket::STATUS_ASSIGNED,
                                                \App\Models\Ticket::STATUS_IN_PROGRESS,
                                                \App\Models\Ticket::STATUS_RESOLVED,
                                                \App\Models\Ticket::STATUS_CLOSED
                                            ] as $status)
                                            <option value="{{ $status }}" @selected($ticket->status === $status)>
                                                {{ str_replace('_', ' ', ucfirst($status)) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="notes" class="form-control form-control-sm" 
                                            rows="2" placeholder="Add notes (optional)"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary w-100">
                                        Update Status
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </div>

                        <!-- Details Card -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title fw-semibold mb-3">
                                    <i class="bi bi-card-checklist me-2"></i>Ticket Details
                                </h6>
                                
                                <div class="list-group list-group-flush">
                                    <!-- Priority -->
                                    <div class="list-group-item px-0 border-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted small">Priority</span>
                                            <span class="fw-semibold">
                                                @php
                                                    $priorityColors = [
                                                        'low' => 'text-success',
                                                        'medium' => 'text-info',
                                                        'high' => 'text-warning',
                                                        'critical' => 'text-danger'
                                                    ];
                                                @endphp
                                                <span class="{{ $priorityColors[$ticket->priority] ?? '' }}">
                                                    <i class="bi bi-flag me-1"></i>
                                                    {{ $ticket->formatted_priority }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Category -->
                                    <div class="list-group-item px-0 border-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted small">Category</span>
                                            <span class="fw-semibold">
                                                <i class="bi bi-tag me-1"></i>
                                                {{ $ticket->category->name ?? 'N/A' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- SLA Status -->
                                    <div class="list-group-item px-0 border-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted small">SLA Status</span>
                                            <span class="fw-semibold">
                                                @php
                                                    $slaColors = [
                                                        'normal' => 'text-success',
                                                        'warning' => 'text-warning',
                                                        'critical' => 'text-danger',
                                                        'overdue' => 'text-danger',
                                                        'completed' => 'text-success'
                                                    ];
                                                @endphp
                                                <span class="{{ $slaColors[$ticket->sla_status] ?? '' }}">
                                                    <i class="bi bi-clock me-1"></i>
                                                    {{ ucfirst($ticket->sla_status) }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Created -->
                                    <div class="list-group-item px-0 border-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted small">Created</span>
                                            <span class="fw-semibold">
                                                {{ $ticket->created_at->format('M d, Y H:i') }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Requester -->
                                    <div class="list-group-item px-0 border-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted small">Requester</span>
                                            <span class="fw-semibold">
                                                {{ $ticket->user->name ?? 'N/A' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Assignee -->
                                    <div class="list-group-item px-0 border-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted small">Assignee</span>
                                            <span class="fw-semibold">
                                                {{ $ticket->assignee->name ?? 'Unassigned' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Assignment Form (for admins/support) -->
                                    @can('assign', $ticket)
                                    <div class="list-group-item px-0 border-0 mt-3">
                                        <form method="POST" action="{{ route('tickets.assign', $ticket) }}">
                                            @csrf
                                            <label class="form-label small fw-semibold">Assign To</label>
                                            <select name="assigned_to" class="form-select form-select-sm">
                                                <option value="">Select assignee</option>
                                                @foreach(\App\Models\User::whereIn('role', ['admin', 'it_support'])->get() as $user)
                                                <option value="{{ $user->id }}" 
                                                    @selected($ticket->assigned_to == $user->id)>
                                                    {{ $user->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary w-100 mt-2">
                                                Assign
                                            </button>
                                        </form>
                                    </div>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Conversation & Description -->
                    <div class="col-lg-8">
                        <!-- Description Card -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body">
                                <h6 class="card-title fw-semibold mb-3">
                                    <i class="bi bi-chat-left-text me-2"></i>Description
                                </h6>
                                <div class="bg-light rounded p-3">
                                    {!! nl2br(e($ticket->description)) !!}
                                </div>
                                
                                <!-- Attachments -->
                                @if($ticket->replies->first()?->attachments)
                                <div class="mt-3">
                                    <h6 class="small fw-semibold mb-2">
                                        <i class="bi bi-paperclip me-1"></i>Attachments
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($ticket->replies->first()->attachments as $attachment)
                                        <a href="{{ Storage::url($attachment['path']) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                                            <i class="bi bi-file-earmark me-1"></i>
                                            {{ Str::limit($attachment['name'], 20) }}
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Conversation -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title fw-semibold mb-3">
                                    <i class="bi bi-chat-dots me-2"></i>Conversation
                                    <span class="badge bg-primary rounded-pill ms-2">
                                        {{ $ticket->replies->count() }}
                                    </span>
                                </h6>

                                <!-- Reply Form -->
                                @can('reply', $ticket)
                                <div class="mb-4">
                                    <form method="POST" action="{{ route('tickets.reply', $ticket) }}" 
                                          enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <textarea name="message" class="form-control" 
                                                      rows="3" 
                                                      placeholder="Type your reply..." 
                                                      required></textarea>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-md-6">
                                                <input type="file" name="attachments[]" 
                                                       class="form-control form-control-sm" 
                                                       multiple>
                                                <div class="form-text small">
                                                    Max 5 files, 5MB each
                                                </div>
                                            </div>
                                            @if(auth()->user()->isAdmin() || auth()->user()->isITSupport())
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input type="checkbox" name="is_internal" 
                                                           value="1" 
                                                           class="form-check-input" 
                                                           id="internalNote">
                                                    <label class="form-check-label small" for="internalNote">
                                                        Internal Note (visible to staff only)
                                                    </label>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-send me-1"></i>Send Reply
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                @endcan

                                <!-- Replies List -->
                                <div class="replies-list">
                                    @forelse($ticket->replies as $reply)
                                    <div class="card mb-3 {{ $reply->is_internal ? 'border-info' : '' }}">
                                        <div class="card-body">
                                            <!-- Reply Header -->
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <h6 class="mb-0 fw-semibold">
                                                        {{ $reply->user->name }}
                                                        @if($reply->is_internal)
                                                        <span class="badge bg-info text-dark ms-2">
                                                            Internal Note
                                                        </span>
                                                        @endif
                                                    </h6>
                                                    <small class="text-muted">
                                                        {{ $reply->created_at->format('M d, Y H:i') }}
                                                        ({{ $reply->created_at->diffForHumans() }})
                                                    </small>
                                                </div>
                                                @if($reply->attachments_count > 0)
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-paperclip me-1"></i>
                                                    {{ $reply->attachments_count }}
                                                </span>
                                                @endif
                                            </div>

                                            <!-- Reply Content -->
                                            <div class="mb-3">
                                                {!! nl2br(e($reply->message)) !!}
                                            </div>

                                            <!-- Attachments -->
                                            @if($reply->attachments)
                                            <div class="attachments mt-3">
                                                <h6 class="small fw-semibold mb-2">
                                                    <i class="bi bi-paperclip me-1"></i>Attachments
                                                </h6>
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($reply->attachments as $attachment)
                                                    <a href="{{ Storage::url($attachment['path']) }}" 
                                                       target="_blank" 
                                                       class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                                                        <i class="bi bi-file-earmark me-1"></i>
                                                        {{ Str::limit($attachment['name'], 20) }}
                                                    </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @empty
                                    <div class="text-center py-4">
                                        <i class="bi bi-chat-square-text fs-1 text-muted mb-3"></i>
                                        <p class="text-muted">No replies yet. Be the first to respond!</p>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .replies-list .card:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease;
    }
    
    .bg-primary-subtle {
        background-color: rgba(13, 110, 253, 0.1);
    }
    
    .bg-info-subtle {
        background-color: rgba(13, 202, 240, 0.1);
    }
    
    .bg-warning-subtle {
        background-color: rgba(255, 193, 7, 0.1);
    }
    
    .bg-success-subtle {
        background-color: rgba(25, 135, 84, 0.1);
    }
</style>
@endpush