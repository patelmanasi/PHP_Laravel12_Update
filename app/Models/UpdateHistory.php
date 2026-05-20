<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UpdateHistory extends Model
{
    protected $fillable=[
        'old_version',
        'new_version',
        'status',
        'duration'
    ];
}