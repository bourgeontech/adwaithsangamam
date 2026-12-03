<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountAdjustment extends Model
{
    protected $guarded = [''];

    // column => label shown in the admin page. Only the ground count is adjustable
    // for now; the table also has coordinators / gallery / kumkumarchana columns,
    // which can be switched on again by adding them back here.
    const COUNTERS = [
        'ground' => 'Ayyappa Swamies (ground)',
    ];

    // The single settings row (all zeros until the admin saves it)
    public static function current()
    {
        return static::first() ?? new static(array_fill_keys(array_keys(self::COUNTERS), 0));
    }

    // Real count plus the admin-added count, never below zero
    public function apply($counter, $realCount)
    {
        return max(0, $realCount + (int) $this->{$counter});
    }
}
