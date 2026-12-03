<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Temple extends Model
{
   protected $guarded = [''];

public function district()
{
    return $this->belongsTo(District::class, 'district_id');
}

public function mandal()
{
    return $this->belongsTo(Mandal::class, 'mandal_id');
}
}