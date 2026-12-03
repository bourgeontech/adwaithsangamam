<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;

class EventRSVP extends Model
{

    protected $table = 'event_rsvps';

    protected $guarded = [''];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

}

