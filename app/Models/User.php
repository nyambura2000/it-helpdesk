<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department',
        'phone',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Add these relationships to your existing User model:

    // In app/Models/User.php
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    public function ticketReplies()
    {
        return $this->hasMany(TicketReply::class);
    }

    // Scopes
    public function scopeItStaff($query)
    {
        return $query->whereIn('role', ['it_support', 'it_operator']);
    }

    // Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isITSupport()
    {
        return in_array($this->role, ['it_support', 'it_operator']);
    }
}