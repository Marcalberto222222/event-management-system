<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'student_id',
        'claimed_at',
        'certificate_file',
        'form_completed', // ADD THIS
    ];

    protected $casts = [
        'claimed_at' => 'datetime',
        'form_completed' => 'boolean', // ADD THIS
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}