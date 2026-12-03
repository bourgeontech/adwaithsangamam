<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestGroup extends Model
{
    protected $guarded = [''];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function guests()
    {
        return $this->hasMany(SpecialGuest::class)->orderBy('sort_order')->latest();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
