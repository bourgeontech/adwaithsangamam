<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;

class Complaint extends Model
{

    protected $guarded = [''];

    public function family()
    {
        return $this->belongsTo(Family::class, 'family_id');
    }


}

