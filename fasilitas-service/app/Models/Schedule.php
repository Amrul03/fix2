<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $guarded = [];

    protected $fillable = [
    'facility_id', 'start_time', 'end_time', 'status',
];

}