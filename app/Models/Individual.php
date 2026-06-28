<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Individual extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    protected $fillable = [
        'uuid', 'household_id', 'full_name', 'nin', 'nin_hash',
        'phone_number', 'sex', 'age', 'age_group', 'age_band',
        'relationship_to_head', 'education_level', 'employment_status',
        'body_health_status', 'voter_status', 'voter_category',
        'has_nin', 'is_refugee', 'is_immigrant', 'is_disabled',
        'crime_in_family', 'crime_rate_scale', 'crime_age',
        'remarks', 'created_by', 'device_id', 'sync_status',
    ];

    protected $casts = [
        'age' => 'integer',
        'crime_rate_scale' => 'integer',
        'crime_age' => 'integer',
        'voter_status' => 'boolean',
        'has_nin' => 'boolean',
        'is_refugee' => 'boolean',
        'is_immigrant' => 'boolean',
        'is_disabled' => 'boolean',
        'crime_in_family' => 'nullable',
    ];

    protected static function booted(): void
    {
        static::creating(function (Individual $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });

        static::saving(function (Individual $model) {
            $model->deriveAgeGroup();
        });
    }

    public function setNinAttribute($value)
    {
        if ($value) {
            $this->attributes['nin'] = encrypt($value);
            $this->attributes['nin_hash'] = hash('sha256', $value);
            $this->attributes['has_nin'] = true;
        } else {
            $this->attributes['nin'] = null;
            $this->attributes['nin_hash'] = null;
            $this->attributes['has_nin'] = false;
        }
    }

    public function getNinDecryptedAttribute()
    {
        return $this->nin ? decrypt($this->nin) : null;
    }

    public function setPhoneNumberAttribute($value)
    {
        $this->attributes['phone_number'] = $value ? encrypt($value) : null;
    }

    public function getPhoneNumberDecryptedAttribute()
    {
        return $this->phone_number ? decrypt($this->phone_number) : null;
    }

    public function deriveAgeGroup(): void
    {
        $age = $this->age ?? 0;

        if ($age <= 11) {
            $this->age_group = 'child';
            $this->age_band = '0_11';
        } elseif ($age <= 17) {
            $this->age_group = 'teen';
            $this->age_band = '12_17';
        } elseif ($age <= 30) {
            $this->age_group = 'youth';
            $this->age_band = '18_30';
        } elseif ($age <= 45) {
            $this->age_group = 'adult';
            $this->age_band = '31_45';
        } elseif ($age <= 69) {
            $this->age_group = 'adult';
            $this->age_band = '46_69';
        } else {
            $this->age_group = 'elderly';
            $this->age_band = '70_100';
        }
    }

    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
