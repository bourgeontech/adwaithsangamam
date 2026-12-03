<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevoteeAddress extends Model
{
    protected $table = 'devotee_addresses';

    // Allow all fields except id
    protected $guarded = ['id'];

    // Relationship
    public function devotee()
    {
        return $this->belongsTo(Devotee::class);
    }
    
    // ✅ ADD THESE TWO
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function mandal()
    {
        return $this->belongsTo(Mandal::class, 'mandal_id');
    }
}