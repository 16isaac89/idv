<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Illuminate\Support\Str;

class County extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    protected $fillable = ['uuid', 'name', 'code', 'district_id', 'is_active', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::creating(function (County $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function subCounties()
    {
        return $this->hasMany(SubCounty::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
