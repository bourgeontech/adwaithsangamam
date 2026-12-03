<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceScan extends Model
{
    public $timestamps = false;

    protected $fillable = ['devotee_id', 'event', 'scanned_by', 'scanned_at'];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function devotee()
    {
        return $this->belongsTo(Devotee::class);
    }

    public function scannedBy()
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }
}
