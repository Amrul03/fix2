<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $guarded = [];

    public function facilityType()
    {
        return $this->belongsTo(FacilityType::class, 'facility_type_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'facility_id');
    }
}
