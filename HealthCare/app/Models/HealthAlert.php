<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthAlert extends Model
{
    //
    protected $fillable = [
        'user_id',
        'sensor_id',
        'alerted_at',
    ];
}
