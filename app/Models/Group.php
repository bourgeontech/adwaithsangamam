<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $table = 'guru_groups';

    protected $fillable = [
        'batch_id',
        'group_name',
        'guruswamy_id',
        'kanni_count',
        'swami_count',
        'total_count',
        'status',
    ];
}