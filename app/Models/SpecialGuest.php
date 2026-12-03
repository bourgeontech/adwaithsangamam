<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialGuest extends Model
{
    protected $guarded = [''];

    protected $casts = [
        'is_active'  => 'boolean',
        'visit_date' => 'date',
    ];

    public function group()
    {
        return $this->belongsTo(GuestGroup::class, 'guest_group_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->latest();
    }

    // Shows a "Newly Invited" badge for 30 days after the guest is added
    public function getIsNewAttribute()
    {
        return $this->created_at && $this->created_at->gt(now()->subDays(30));
    }

    public function getInitialsAttribute()
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    }
}
