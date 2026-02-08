@extends('layouts.app')

@section('title', 'Manage Tickets')

@section('content')
    <div class="min-vh-100 py-5">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Manage Tickets</h2>
                    <p class="text-muted small">View and manage all your support requests</p>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>New Ticket
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-1">Total Tickets</h6>
                                    <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                                </div>
                                <div class="bg-primary-subtle rounded-circle p-3">
                                    <i class="bi bi-ticket text-primary fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-1">Open Tickets</h6>
                                    <h3 class="fw-bold mb-0">{{ $stats['open'] }}</h3>
                                </div>
                                <div class="bg-warning-subtle rounded-circle p-3">
                                    <i class="bi bi-clock text-warning fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-1">Overdue Tickets</h6>
                                    <h3 class="fw-bold mb-0">{{ $stats['overdue'] }}</h3>
                                </div>
                                <div class="bg-danger-subtle rounded-circle p-3">
                                    <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted small mb-1">My Assigned</h6>
                                    <h3 class="fw-bold mb-0">
                                        {{ auth()->user()->assignedTickets()->open()->count() }}
                                    </h3>
                                </div>
                                <div class="bg-info-subtle rounded-circle p-3">
                                    <i class="bi bi-person-check text-info fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('tickets.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>
                                        Open
                                    </option>
                                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>
                                        Assigned
                                    </option>
                                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>
                                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>
                                        Resolved
                                    </option>
                                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>
                                        Closed
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Priority</label>
                                <select name="priority" class="form-select">
                                    <option value="">All Priority</option>
                                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>
                                        Low
                                    </option>
                                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>
                                        Medium
                                    </option>
                                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>
                                        High
                                    </option>
                                    <option value="critical" {{ request('priority') == 'critical' ? 'selected' : '' }}>
                                        Critical
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach($categories ?? \App\Models\TicketCategory::all() as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <div class="d-flex gap-2 w-100">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="bi bi-filter me-1"></i>Filter
                                    </button>
                                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tickets Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    @if($tickets->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-4">Ticket #</th>
                                        <th class="border-0">Subject</th>
                                        <th class="border-0">Category</th>
                                        <th class="border-0">Priority</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Created</th>
                                        <th class="border-0">Last Update</th>
                                        <th class="border-0 pe-4 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tickets as $ticket)
                                        <tr class="{{ $ticket->isOverdue() ? 'table-danger' : '' }}">
                                            <td class="ps-4">
                                                <div class="fw-semibold">{{ $ticket->ticket_number }}</div>
                                                <small class="text-muted">{{ $ticket->user->name }}</small>
                                            </td>
                                            <td>
                                                <a href="{{ route('tickets.show', $ticket) }}"
                                                    class="text-decoration-none text-dark fw-semibold">
                                                    {{ Str::limit($ticket->title, 40) }}
                                                </a>
                                                @if($ticket->replies_count > 0)
                                                    <div class="small text-muted">
                                                        <i class="bi bi-chat me-1"></i>{{ $ticket->replies_count }} replies
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">
                                                    {{ $ticket->category->name ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $priorityBadges = [
                                                        'low' => 'bg-success',
                                                        'medium' => 'bg-info',
                                                        'high' => 'bg-warning',
                                                        'critical' => 'bg-danger'
                                                    ];
                                                @endphp
                                                <span class="badge {{ $priorityBadges[$ticket->priority] ?? 'bg-secondary' }}">
                                                    {{ $ticket->formatted_priority }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusBadges = [
                                                        'open' => 'bg-primary',
                                                        'assigned' => 'bg-info',
                                                        'in_progress' => 'bg-warning',
                                                        'resolved' => 'bg-success',
                                                        'closed' => 'bg-secondary'
                                                    ];
                                                @endphp
                                                <span class="badge {{ $statusBadges[$ticket->status] ?? 'bg-secondary' }}">
                                                    {{ $ticket->formatted_status }}
                                                </span>
                                                @if($ticket->isOverdue())
                                                    <span class="badge bg-danger ms-1">Overdue</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="small">{{ $ticket->created_at->format('M d, Y') }}</div>
                                                <div class="small text-muted">{{ $ticket->created_at->format('H:i') }}</div>
                                            </td>
                                            <td>
                                                <div class="small">{{ $ticket->updated_at->diffForHumans() }}</div>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    @can('update', $ticket)
                                                        <a href="{{ route('tickets.edit', $ticket) }}"
                                                            class="btn btn-outline-secondary">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="border-top">
                            <div class="p-3">
                                {{ $tickets->withQueryString()->links() }}
                            </div>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                            </div>
                            <h5 class="fw-semibold mb-2">No Tickets Found</h5>
                            <p class="text-muted small mb-4">
                                @if(request()->hasAny(['status', 'priority', 'category_id', 'search']))
                                    Try adjusting your filters
                                @else
                                    Create your first support ticket to get started
                                @endif
                            </p>
                            <a href="{{ route('tickets.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Create Ticket
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .table> :not(caption)>*>* {
            padding: 1rem 0.5rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }

        .bg-primary-subtle {
            background-color: rgba(13, 110, 253, 0.1);
        }

        .bg-warning-subtle {
            background-color: rgba(255, 193, 7, 0.1);
        }

        .bg-danger-subtle {
            background-color: rgba(220, 53, 69, 0.1);
        }

        .bg-info-subtle {
            background-color: rgba(13, 202, 240, 0.1);
        }
    </style>
@endpush