<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevoteeType extends Model
{
    use HasFactory;

    protected $table = 'devotee_type';

    protected $fillable = [
        'name',
        'min_years',
        
        'max_count',
        'status',
    ];

    protected $casts = [
        'status'    => 'boolean',
        'min_years' => 'integer',
        'max_count' => 'integer',
    ];

    /**
     * One DevoteeType has many Devotees
     */
    public function devotees()
    {
        return $this->hasMany(Devotee::class, 'devotee_type_id');
    }

    /**
     * Scope: Active types only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Find devotee type by number of Sabarimala visits
     */
    public static function bySabarimalaCount(int $count)
    {
        return self::where('status', 1)
            ->where('min_years', '<=', $count)
            ->where(function ($q) use ($count) {
                $q->where('max_years', '>=', $count)
                  ->orWhereNull('max_years');
            })
            ->first();
    }
}
