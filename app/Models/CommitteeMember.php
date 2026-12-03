<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommitteeMember extends Model
{
    protected $guarded = [''];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function committee()
    {
        return $this->belongsTo(Committee::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getInitialsAttribute()
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    }
}
