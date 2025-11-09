<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'organization_id',
        'title',
        'description',
        'event_date',
        'event_end_time',        // NEW
        'registration_start',    // NEW
        'registration_end',      // NEW
        'location',
        'max_capacity',
        'category',
        'status',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'event_end_time' => 'datetime',     // NEW
        'registration_start' => 'datetime', // NEW
        'registration_end' => 'datetime',   // NEW
    ];

    // Relationships
    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function postActivityForm()
    {
        return $this->hasOne(PostActivityForm::class);
    }

    // Helper method to check if registration is open
    public function isRegistrationOpen()
    {
        $now = now();
        
        // If no registration dates set, always open
        if (!$this->registration_start && !$this->registration_end) {
            return true;
        }

        // Check if within registration period
        if ($this->registration_start && $now->lt($this->registration_start)) {
            return false; // Not yet open
        }

        if ($this->registration_end && $now->gt($this->registration_end)) {
            return false; // Already closed
        }

        return true;
    }

    // Get registration status message
    public function registrationStatusMessage()
    {
        if (!$this->registration_start && !$this->registration_end) {
            return 'Open';
        }

        $now = now();

        if ($this->registration_start && $now->lt($this->registration_start)) {
            return 'Opens ' . $this->registration_start->format('M d, Y g:i A');
        }

        if ($this->registration_end && $now->gt($this->registration_end)) {
            return 'Closed';
        }

        if ($this->registration_end) {
            return 'Closes ' . $this->registration_end->format('M d, Y g:i A');
        }

        return 'Open';
    }
}