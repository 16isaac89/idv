<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseholdStatusLog extends Model
{
    protected $fillable = ['household_id', 'from_status', 'to_status', 'changed_by', 'reason'];

    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
