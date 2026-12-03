<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\OtpVerification;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Devotee extends Authenticatable
{
    protected $table = 'devotees';

    public $timestamps = false;

   protected $guarded = [];


    /* ---------------- RELATIONSHIPS ---------------- */

    public function devoteeType()
    {
        return $this->belongsTo(DevoteeType::class, 'devotee_type_id');
    }
public function coordinator()
{
    return $this->belongsTo(Devotee::class, 'coordinator_id');
}
    /**
     * Kanni Swamis under this Guru Swami
     */
    public function kanniSwamis()
    {
        return $this->hasMany(Devotee::class, 'guruswamy_id')
                    ->whereHas('devoteeType', function ($q) {
                        $q->where('name', 'Kanni Swami');
                    });
    }

    /**
     * Guru Swamis under this Pedda Guruswami
     */
    public function guruSwamis()
    {
        return $this->hasMany(Devotee::class, 'pedda_guruswamy_id')
                    ->whereHas('devoteeType', function ($q) {
                        $q->where('name', 'Guru Swami');
                    });
    }

    /* ---------------- DISPLAY LABELS ---------------- */

    // Maps internal attending_for values to their current public-facing display name,
    // without touching the stored value (used by validation, color classes, etc.)
    public static function attendingForLabels(): array
    {
        return [
            'Soundarya Lahari Parayanam' => 'Koti Kumkumarchana',
        ];
    }

    public function getAttendingForLabelAttribute()
    {
        return self::attendingForLabels()[$this->attending_for] ?? $this->attending_for;
    }

    // Maps internal time_slot values to their current public-facing display text,
    // without touching the stored value (used by capacity counting queries, etc.)

    
    public static function timeSlotLabels(): array
    {
        return [
            '10:00-12:00 pm' => '10:00 AM',
        ];
    }

    public function getTimeSlotLabelAttribute()
    {
        return self::timeSlotLabels()[$this->time_slot] ?? $this->time_slot;
    }

    /* ---------------- SCOPES ---------------- */

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeGuru($query)
    {
        return $query->whereHas('devoteeType', fn ($q) =>
            $q->where('name', 'Guru Swami')
        );
    }

    public function scopePeddaGuru($query)
    {
        return $query->whereHas('devoteeType', fn ($q) =>
            $q->where('name', 'Pedda Guruswami')
        );
    }
    
    public function address()
{
    return $this->hasOne(DevoteeAddress::class);
}
public function temple()
{
    return $this->belongsTo(Temple::class, 'temple_id', 'id');
}

public function attendances(): HasMany
{
    return $this->hasMany(Attendance::class, 'devotee_id');
}

public function groupMembers()
{
    return $this->hasMany(Devotee::class, 'coordinator_id');
}
}
