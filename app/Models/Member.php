<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name','relationship', 'phone', 'age', 'job_education', 'blood_group','skills',
    ];

    protected $casts = [
        'skills' => 'array',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function groupMembers()
    {
        return $this->hasMany(GroupMember::class, 'member_id')
                    ->where('type', 'member');
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_members', 'member_id', 'group_id')
                    ->wherePivot('type', 'member');
    }
}
