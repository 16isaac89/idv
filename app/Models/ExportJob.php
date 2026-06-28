<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ExportJob extends Model
{
    protected $fillable = [
        'uuid', 'user_id', 'type', 'filters', 'status',
        'file_path', 'file_name', 'error_message',
    ];

    protected $casts = [
        'filters' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (ExportJob $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Output format is stored inside the filters payload.
     */
    public function getFormatAttribute(): string
    {
        return $this->filters['format'] ?? 'csv';
    }

    public function isDownloadable(): bool
    {
        return $this->status === 'completed' && $this->file_path && file_exists(storage_path('app/' . $this->file_path));
    }
}
