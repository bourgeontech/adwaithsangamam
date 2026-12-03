<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;



class Event extends Model
{
    protected $fillable = [
        'name', 'title', 'description', 'venue', 'event_date',
        'start_time', 'end_time', 'icon', 'highlights', 'status', 'display_order', 'open_to_all',
    ];

    protected $casts = [
        'event_date'  => 'date',
        'open_to_all' => 'boolean',
    ];

    /* ---------------- ELIGIBLE DEVOTEES ---------------- */

    // Stored attending_for values that belong to this event: its own name plus any
    // old value that is now displayed under this name (e.g. Soundarya Lahari Parayanam → Koti Kumkumarchana)
    public function attendingForValues(): array
    {
        $renamed = array_keys(array_filter(Devotee::attendingForLabels(), function ($label) {
            return $label === $this->name;
        }));

        return array_values(array_unique(array_merge([$this->name], $renamed)));
    }

    // Devotees whose pass is valid for this event. A pre-event (open_to_all) has no
    // registration of its own, so everyone registered for any event can attend with their existing QR.
    public function eligibleDevotees()
    {
        return $this->open_to_all
            ? Devotee::query()
            : Devotee::whereIn('attending_for', $this->attendingForValues());
    }

    public function accepts(Devotee $devotee): bool
    {
        return $this->open_to_all || in_array($devotee->attending_for, $this->attendingForValues(), true);
    }

    public function sessions()
    {
        return $this->hasMany(EventSession::class)->orderBy('sort_order');
    }

    // Convert the newline-separated highlights into an array for the API response
    public function getHighlightsListAttribute()
    {
        return $this->highlights ? explode("\n", $this->highlights) : [];
    }
}



