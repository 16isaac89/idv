<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Household extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    protected $fillable = [
        'uuid', 'household_code', 'region_id', 'district_id', 'county_id',
        'sub_county_id', 'parish_id', 'village_id',
        'household_head_name', 'household_head_phone', 'household_head_phone_hash',
        'household_size', 'latitude', 'longitude', 'gps_accuracy',
        'consent_captured', 'consent_method', 'consent_at',
        'water_source', 'energy_source', 'land_tenure', 'primary_income_activity',
        'secondary_income_activity', 'agriculture_crops', 'livestock_kept',
        'fishing_activity', 'meals_per_day', 'vulnerability_indicators',
        'asset_ownership', 'status', 'sync_status',
        'created_by', 'reviewed_by', 'approved_by',
        'flagged_reason', 'rejected_reason', 'device_id', 'last_synced_at',
    ];

    protected $casts = [
        'secondary_income_activity' => 'array',
        'agriculture_crops' => 'array',
        'livestock_kept' => 'array',
        'vulnerability_indicators' => 'array',
        'asset_ownership' => 'array',
        'consent_captured' => 'boolean',
        'fishing_activity' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'gps_accuracy' => 'decimal:2',
        'household_size' => 'integer',
        'meals_per_day' => 'integer',
        'consent_at' => 'datetime',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Household $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
            if (empty($model->household_code)) {
                $model->household_code = 'HH-' . strtoupper(Str::random(8));
            }
        });
    }

    public function setHouseholdHeadPhoneAttribute($value)
    {
        if ($value) {
            $this->attributes['household_head_phone'] = encrypt($value);
            $this->attributes['household_head_phone_hash'] = hash('sha256', $value);
        }
    }

    public function getHouseholdHeadPhoneDecryptedAttribute()
    {
        return $this->household_head_phone ? decrypt($this->household_head_phone) : null;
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
        return $this->belongsTo(SubCounty::class, 'sub_county_id');
    }

    public function parish()
    {
        return $this->belongsTo(Parish::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    public function individuals()
    {
        return $this->hasMany(Individual::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(HouseholdStatusLog::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function transitionTo(string $status, ?string $reason = null, ?int $userId = null): bool
    {
        $transitions = [
            'draft' => ['synced'],
            'synced' => ['under_review'],
            'under_review' => ['approved', 'rejected', 'flagged', 'correction_required'],
            'correction_required' => ['synced'],
        ];

        $allowed = $transitions[$this->status] ?? [];
        if (!in_array($status, $allowed)) {
            return false;
        }

        $fromStatus = $this->status;
        $this->status = $status;

        if ($status === 'approved') {
            $this->approved_by = $userId;
        }
        if ($status === 'under_review' || $status === 'flagged') {
            $this->reviewed_by = $userId;
        }
        if ($status === 'flagged') {
            $this->flagged_reason = $reason;
        }
        if ($status === 'rejected') {
            $this->rejected_reason = $reason;
        }

        $this->save();

        HouseholdStatusLog::create([
            'household_id' => $this->id,
            'from_status' => $fromStatus,
            'to_status' => $status,
            'changed_by' => $userId,
            'reason' => $reason,
        ]);

        return true;
    }
}
