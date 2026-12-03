<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;

class Membership extends Model
{

    protected $guarded = [''];

    public function scopeActive($query)
    {
        return $query->where('start_date', '<=', now())
                     ->where('end_date', '>=', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('end_date', '<', now());
    }

    public function scopePending($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function family()
    {
        return $this->belongsTo(Family::class, 'family_id');
    }


}

