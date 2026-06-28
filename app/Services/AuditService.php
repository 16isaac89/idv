<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuditService
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function log(
        string $action,
        $model,
        array $oldValues = [],
        array $newValues = [],
        array $extras = []
    ): AuditLog {
        $user = Auth::user();

        $modelClass = is_string($model) ? $model : get_class($model);
        $modelId = is_string($model) ? null : $model->getKey();

        $old = !empty($oldValues) ? $oldValues : null;
        $new = !empty($newValues) ? $newValues : null;

        return AuditLog::create(array_merge([
            'user_id' => $user ? $user->id : null,
            'action' => $action,
            'auditable_type' => $modelClass,
            'auditable_id' => $modelId,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
            'device_id' => $this->request->header('X-Device-Id') ?? $extras['device_id'] ?? null,
            'lat' => $this->request->input('lat') ?? $extras['lat'] ?? null,
            'lng' => $this->request->input('lng') ?? $extras['lng'] ?? null,
            'extra_data' => !empty($extras) ? $extras : null,
        ], $this->scopeColumns()));
    }

    public function logBatch(string $action, string $modelClass, array $records, array $extras = []): array
    {
        $results = [];

        foreach ($records as $record) {
            $results[] = $this->log(
                $action,
                $modelClass,
                $record['old_values'] ?? [],
                $record['new_values'] ?? [],
                array_merge($extras, $record['extras'] ?? [])
            );
        }

        return $results;
    }

    public function getRecentActivity(int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return AuditLog::with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getModelHistory($model, string $modelClass = null): \Illuminate\Database\Eloquent\Collection
    {
        $modelClass = $modelClass ?? get_class($model);
        $modelId = is_string($model) ? $model : $model->getKey();

        return AuditLog::where('auditable_type', $modelClass)
            ->where('auditable_id', $modelId)
            ->with('user')
            ->latest()
            ->get();
    }

    public function getUserActivity(int $userId, int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return AuditLog::where('user_id', $userId)
            ->with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }

    protected function scopeColumns(): array
    {
        return [];
    }
}
