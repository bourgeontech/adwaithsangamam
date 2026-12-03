<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'devotee_id', 'event', 'status', 'marked_by', 'marked_at',
        'entry_count', 'last_entry_at', 'last_entry_by',
    ];

    protected $casts = [
        'marked_at'     => 'datetime',
        'last_entry_at' => 'datetime',
        'entry_count'   => 'integer',
    ];

    public function devotee()
    {
        return $this->belongsTo(Devotee::class);
    }

    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    public function lastEntryBy()
    {
        return $this->belongsTo(User::class, 'last_entry_by');
    }
}
