<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $table = 'batches';

    protected $fillable = [
        'batch_name',
        'pedda_guruswamy_id',
        'total_groups',
        'status',
    ];
}