<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;


class Family extends Authenticatable
{

    use HasApiTokens, HasFactory;
    
    protected $fillable = [
        'family_name', 'address', 'family_phone','password', 'residence_number', 'description','family_blood_group','family_age','ownership','job','skills',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'skills' => 'array',
    ];

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function groupMembers()
    {
        return $this->hasMany(GroupMember::class, 'member_id')
                    ->where('type', 'family');
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_members', 'member_id', 'group_id')
                    ->wherePivot('type', 'family');
    }

}
