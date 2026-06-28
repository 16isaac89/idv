<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserLocationAssignment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'region_id',
        'district_id',
        'county_id',
        'sub_county_id',
        'parish_id',
        'village_id',
        'role_scope',
        'is_active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function county()
    {
        return $this->belongsTo(County::class);
    }

    public function subCounty()
    {
        return $this->belongsTo(SubCounty::class);
    }

    public function parish()
    {
        return $this->belongsTo(Parish::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }
}
