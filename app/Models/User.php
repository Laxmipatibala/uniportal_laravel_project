<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Payment;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'unique_id',
        'role',
        'status',
        'approval_status',
        'disapproval_reason',
        'phone',
        'organization',
        'bio',
        'profile_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function events()
    {
        return $this->hasMany(Event::class, 'event_organizer_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE HELPERS (FIXED)
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEventOrganizer(): bool
    {
        return in_array($this->role, ['proposer', 'event_organizer'], true);
    }

    public function isEndUser(): bool
    {
        return $this->role === 'end-user';
    }

    /*
    |--------------------------------------------------------------------------
    | CLEAN DISPLAY LABEL (IMPORTANT FIX)
    |--------------------------------------------------------------------------
    */

    public function getRoleLabelAttribute()
    {
        return match ($this->role) {
            'proposer', 'event_organizer' => 'Event Organizer',
            'admin'      => 'Admin',
            'end-user'   => 'User',
            default      => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }

    public function isDisapproved(): bool
    {
        return $this->approval_status === 'disapproved';
    }

    public function isRejected(): bool
    {
        return $this->isDisapproved();
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVAL STATUS HELPERS
    |--------------------------------------------------------------------------
    */

    public function isPending(): bool
    {
        return $this->approval_status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }
}