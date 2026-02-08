<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    /**
     * Display a listing of tickets.
     */
    public function index()
    {
        $user = Auth::user();

        // Use scopes for better query organization
        $tickets = Ticket::with(['user', 'assignee', 'category'])
            ->when(!$user->isAdmin() && !$user->isITSupport(), function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get ticket statistics
        $stats = [
            'total' => $tickets->total(),
            'open' => $user->isAdmin() || $user->isITSupport()
                ? Ticket::open()->count()
                : Ticket::open()->createdBy($user->id)->count(),
            'overdue' => $user->isAdmin() || $user->isITSupport()
                ? Ticket::overdue()->count()
                : Ticket::overdue()->createdBy($user->id)->count(),
        ];

        return view('pages.tickets.index', compact('tickets', 'stats'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create()
    {
        $categories = TicketCategory::orderBy('name')->get();
        return view('pages.tickets.create', compact('categories'));
    }

    /**
     * Store a newly created ticket in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $this->validateTicketRequest($request);

            // Create ticket
            $ticket = Ticket::create([
                'ticket_number' => (new Ticket())->generateTicketNumber(),
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category_id' => $validated['category_id'],
                'priority' => $validated['priority'],
                'status' => Ticket::STATUS_OPEN,
                'sla_hours' => $this->calculateSlaHours($validated['priority']),
            ]);

            // Handle attachments if present
            $this->handleAttachments($request, $ticket);

            // Log activity
            Log::info('Ticket created', [
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'ticket_number' => $ticket->ticket_number,
            ]);

            // Send notifications (uncomment when ready)
            // $this->sendTicketCreatedNotifications($ticket);

            return redirect()->route('tickets.show', $ticket)
                ->with('success', 'Ticket created successfully! Ticket #: ' . $ticket->ticket_number);

        } catch (\Exception $e) {
            Log::error('Ticket creation failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'request' => $request->except('attachments'),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create ticket. Please try again.');
        }
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        // Load related data
        $ticket->load(['user', 'assignee', 'category', 'replies.user']);

        // Mark as read or update last viewed
        if (Auth::check() && $ticket->user_id !== Auth::id()) {
            // Update last viewed by support staff
        }

        return view('pages.tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified ticket.
     */
    public function edit(Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $categories = TicketCategory::orderBy('name')->get();
        return view('pages.tickets.edit', compact('ticket', 'categories'));
    }

    /**
     * Update the specified ticket in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority' => 'required|in:' . implode(',', [
                Ticket::PRIORITY_LOW,
                Ticket::PRIORITY_MEDIUM,
                Ticket::PRIORITY_HIGH,
                Ticket::PRIORITY_CRITICAL
            ]),
        ]);

        $ticket->update($validated);

        Log::info('Ticket updated', [
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket updated successfully!');
    }

    /**
     * Update ticket status.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $this->authorize('updateStatus', $ticket);

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_ASSIGNED,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_RESOLVED,
                Ticket::STATUS_CLOSED
            ]),
            'notes' => 'nullable|string|max:500',
        ]);

        $oldStatus = $ticket->status;
        $newStatus = $validated['status'];

        // Update ticket with appropriate timestamps
        $updateData = ['status' => $newStatus];

        if ($newStatus === Ticket::STATUS_RESOLVED && $oldStatus !== Ticket::STATUS_RESOLVED) {
            $updateData['resolved_at'] = now();
        } elseif ($newStatus === Ticket::STATUS_CLOSED && $oldStatus === Ticket::STATUS_RESOLVED) {
            // Already resolved, just closing
        } elseif ($newStatus === Ticket::STATUS_OPEN && in_array($oldStatus, [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED])) {
            $updateData['resolved_at'] = null;
        }

        $ticket->update($updateData);

        // Add status change note if provided
        if (!empty($validated['notes'])) {
            TicketReply::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'message' => "Status changed from " . str_replace('_', ' ', $oldStatus) .
                    " to " . str_replace('_', ' ', $newStatus) .
                    ". Note: " . $validated['notes'],
                'is_internal' => true,
            ]);
        }

        Log::info('Ticket status updated', [
            'ticket_id' => $ticket->id,
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Ticket status updated successfully!');
    }

    /**
     * Assign ticket to a user.
     */
    public function assign(Request $request, Ticket $ticket)
    {
        $this->authorize('assign', $ticket);

        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $ticket->assignTo($validated['assigned_to']);

        // Add assignment note
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => "Ticket assigned to " . $ticket->assignee->name,
            'is_internal' => true,
        ]);

        Log::info('Ticket assigned', [
            'ticket_id' => $ticket->id,
            'assigned_to' => $validated['assigned_to'],
            'assigned_by' => Auth::id(),
        ]);

        return back()->with('success', 'Ticket assigned successfully!');
    }

    /**
     * Add a reply to the ticket.
     */
    public function addReply(Request $request, Ticket $ticket)
    {
        $this->authorize('reply', $ticket);

        $validated = $request->validate([
            'message' => 'required|string|min:5',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:5120',
            'is_internal' => 'boolean',
        ]);

        $reply = TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
            'is_internal' => $validated['is_internal'] ?? false,
        ]);

        // Handle attachments
        $this->handleReplyAttachments($request, $reply);

        // Update ticket status if it was closed/resolved and user is replying
        if (
            in_array($ticket->status, [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED]) &&
            !($validated['is_internal'] ?? false)
        ) {
            $ticket->reopen();
        }

        Log::info('Reply added to ticket', [
            'ticket_id' => $ticket->id,
            'reply_id' => $reply->id,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Reply added successfully!');
    }

    /**
     * Validate ticket creation/update request.
     */
    private function validateTicketRequest(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority' => 'required|in:' . implode(',', [
                Ticket::PRIORITY_LOW,
                Ticket::PRIORITY_MEDIUM,
                Ticket::PRIORITY_HIGH,
                Ticket::PRIORITY_CRITICAL
            ]),
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:5120|mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,txt',
        ]);
    }

    /**
     * Calculate SLA hours based on priority.
     */
    private function calculateSlaHours(string $priority): int
    {
        return match ($priority) {
            Ticket::PRIORITY_CRITICAL => 4,
            Ticket::PRIORITY_HIGH => 8,
            Ticket::PRIORITY_MEDIUM => 24,
            Ticket::PRIORITY_LOW => 72,
            default => 24,
        };
    }

    /**
     * Handle ticket attachments.
     */
    private function handleAttachments(Request $request, Ticket $ticket): void
    {
        if (!$request->hasFile('attachments')) {
            return;
        }

        $attachments = [];
        foreach ($request->file('attachments') as $file) {
            $path = $file->store("tickets/{$ticket->id}/attachments", 'public');
            $attachments[] = [
                'name' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        }

        // Store attachments in first reply or as separate model
        if (!empty($attachments)) {
            TicketReply::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'message' => 'Ticket created with attachments',
                'attachments' => $attachments,
                'is_internal' => false,
            ]);
        }
    }

    /**
     * Handle reply attachments.
     */
    private function handleReplyAttachments(Request $request, TicketReply $reply): void
    {
        if (!$request->hasFile('attachments')) {
            return;
        }

        $attachments = [];
        foreach ($request->file('attachments') as $file) {
            $path = $file->store("tickets/{$reply->ticket_id}/replies/{$reply->id}", 'public');
            $attachments[] = [
                'name' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        }

        $reply->update(['attachments' => $attachments]);
    }
}