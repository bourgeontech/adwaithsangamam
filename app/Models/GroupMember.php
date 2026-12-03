<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;

class GroupMember extends Model
{

    protected $guarded = [''];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function family()
    {
        return $this->belongsTo(Family::class, 'member_id')->where('type', 'family');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id')->where('type', 'member');
    }


}

