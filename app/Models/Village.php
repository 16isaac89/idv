<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Illuminate\Support\Str;

class Village extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    protected $fillable = ['uuid', 'name', 'code', 'parish_id', 'is_active', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::creating(function (Village $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function parish()
    {
        return $this->belongsTo(Parish::class);
    }

    public function households()
    {
        return $this->hasMany(Household::class);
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
