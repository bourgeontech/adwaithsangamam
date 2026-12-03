<?php


// app/Models/EventSession.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSession extends Model
{
    protected $fillable = ['event_id', 'session_name', 'start_time', 'end_time', 'capacity_text', 'sort_order'];
    public $timestamps = false;

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}