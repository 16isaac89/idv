<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Illuminate\Support\Str;

class District extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    protected $fillable = ['uuid', 'name', 'code', 'region_id', 'is_active', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::creating(function (District $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function counties()
    {
        return $this->hasMany(County::class);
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
