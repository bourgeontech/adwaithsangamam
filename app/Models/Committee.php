<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Committee extends Model
{
    protected $guarded = [''];

    protected $casts = [
        'is_active' => 'boolean',
        'is_core'   => 'boolean',
    ];

    public function members()
    {
        return $this->hasMany(CommitteeMember::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Core Committee-1 … N: shown on their own page as a names-only list
    public function scopeCore($query, $core = true)
    {
        return $query->where('is_core', $core);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
