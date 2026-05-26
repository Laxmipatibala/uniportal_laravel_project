<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $casts = [
        'event_date' => 'date',
        'ticket_price' => 'decimal:2',
    ];

    protected $appends = ['registration_closed'];

    protected $fillable = [
        'event_organizer_id',
        'title',
        'description',
        'category',
        'venue',
        'location',
        'event_date',
        'event_time',
        'organizer_name',
        'contact_email',
        'contact_phone',
        'contact_whatsapp',
        'contact_website',
        'contact_social',
        'banner_image',
        'ticket_price',
        'status',
        'disapproval_reason',
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'event_organizer_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function getTicketsSoldAttribute()
    {
        return $this->registrations()->where('status', 'confirmed')->count();
    }
}