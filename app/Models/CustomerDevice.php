<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDevice extends Model
{
    protected $fillable = ['family_id', 'fcm_token'];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }
}
