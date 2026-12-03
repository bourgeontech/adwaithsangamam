<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = ['name', 'state'];

    public function mandals()
    {
        return $this->hasMany(Mandal::class);
    }
}