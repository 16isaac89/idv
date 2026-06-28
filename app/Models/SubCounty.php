<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Illuminate\Support\Str;

class SubCounty extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    protected $table = 'sub_counties';
    protected $fillable = ['uuid', 'name', 'code', 'county_id', 'is_active', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::creating(function (SubCounty $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function county()
    {
        return $this->belongsTo(County::class);
    }

    public function parishes()
    {
        return $this->hasMany(Parish::class);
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
