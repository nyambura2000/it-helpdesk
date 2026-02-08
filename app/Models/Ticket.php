<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'title',
        'description',
        'category_id',
        'priority',
        'status',
        'assigned_to',
        'assigned_at',
        'resolved_at',
        'sla_hours'
    ];

    protected $casts = [
        'priority' => 'string',
        'status' => 'string',
        'assigned_at' => 'datetime',
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Priority constants
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_CRITICAL = 'critical';

    // Status constants
    const STATUS_OPEN = 'open';
    const STATUS_ASSIGNED = 'assigned';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'category_id');
    }

    public function replies()
    {
        return $this->hasMany(TicketReply::class)->orderBy('created_at');
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->whereIn('status', [self::STATUS_OPEN, self::STATUS_ASSIGNED, self::STATUS_IN_PROGRESS]);
    }

    public function scopeClosed($query)
    {
        return $query->whereIn('status', [self::STATUS_RESOLVED, self::STATUS_CLOSED]);
    }

    public function scopeOverdue($query)
    {
        return $query->open()->whereRaw('DATE_ADD(created_at, INTERVAL sla_hours HOUR) < NOW()');
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    // Methods
    public function generateTicketNumber()
    {
        return 'TICKET-' . strtoupper(uniqid());
    }

    public function isOverdue()
    {
        if ($this->status === self::STATUS_RESOLVED || $this->status === self::STATUS_CLOSED) {
            return false;
        }

        $dueDate = $this->created_at->addHours($this->sla_hours);
        return now()->greaterThan($dueDate);
    }

    public function getSlaStatusAttribute()
    {
        if ($this->status === self::STATUS_RESOLVED || $this->status === self::STATUS_CLOSED) {
            return 'completed';
        }

        if ($this->isOverdue()) {
            return 'overdue';
        }

        $hoursPassed = $this->created_at->diffInHours(now(), false);
        $percentage = ($hoursPassed / $this->sla_hours) * 100;

        if ($percentage > 75) {
            return 'critical';
        } elseif ($percentage > 50) {
            return 'warning';
        }

        return 'normal';
    }

    public function getRemainingSlaHoursAttribute()
    {
        if ($this->status === self::STATUS_RESOLVED || $this->status === self::STATUS_CLOSED) {
            return 0;
        }

        $dueDate = $this->created_at->addHours($this->sla_hours);
        return max(0, now()->diffInHours($dueDate, false));
    }

    public function assignTo($userId)
    {
        $this->update([
            'assigned_to' => $userId,
            'assigned_at' => now(),
            'status' => self::STATUS_ASSIGNED
        ]);
    }

    public function markAsInProgress()
    {
        $this->update(['status' => self::STATUS_IN_PROGRESS]);
    }

    public function resolve()
    {
        $this->update([
            'status' => self::STATUS_RESOLVED,
            'resolved_at' => now()
        ]);
    }

    public function close()
    {
        $this->update(['status' => self::STATUS_CLOSED]);
    }

    public function reopen()
    {
        $this->update(['status' => self::STATUS_OPEN]);
    }

    // Accessors
    public function getFormattedPriorityAttribute()
    {
        return ucfirst($this->priority);
    }

    public function getFormattedStatusAttribute()
    {
        return str_replace('_', ' ', ucfirst($this->status));
    }
}