<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCancellation extends Model
{
    protected $fillable = [
        'event_id',
        'organizer_id',
        'reason',
        'status',
        'reviewed_by',
        'reviewed_at'
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}