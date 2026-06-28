<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SyncQueue extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'device_id', 'action', 'record_type',
        'record_uuid', 'payload', 'status', 'attempts', 'error_message',
        'last_attempt_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'attempts' => 'integer',
        'last_attempt_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
