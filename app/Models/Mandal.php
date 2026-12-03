<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mandal extends Model
{
    protected $fillable = ['district_id', 'name'];

    public function district()
    {
        return $this->belongsTo(District::class);
    }
    
    
    
    
    
    // App\Models\Mandal.php
public function devoteeAddresses()
{
    return $this->hasMany(\App\Models\DevoteeAddress::class, 'mandal_id');
}
}