<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostActivityForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',        // ← ADD THIS
        'questions',
        'is_required',
    ];

    protected $casts = [
        'questions' => 'array',
        'is_required' => 'boolean',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function responses()
    {
        return $this->hasMany(PostActivityResponse::class);
    }
}