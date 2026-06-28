<?php

namespace App\Services;

use App\Models\Household;
use App\Models\Individual;
use App\Models\Voter;
use App\Models\UserDevice;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SyncService
{
    protected AuditService $auditService;
    protected LocationScope $locationScope;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    public function upload(array $records, int $userId, string $deviceId): array
    {
        $results = [];
        $user = User::find($userId);

        if (!$user) {
            return ['success' => false, 'message' => 'User not found', 'results' => []];
        }

        DB::beginTransaction();

        try {
            foreach ($records as $record) {
                $results[] = $this->processRecord($record, $user, $deviceId);
            }

            DB::commit();

            $this->updateDeviceSyncStatus($deviceId, $userId, $results);

            return [
                'success' => true,
                'results' => $results,
                'processed_at' => now()->toIso8601String(),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage(),
                'results' => $results,
            ];
        }
    }

    protected function processRecord(array $record, User $user, string $deviceId): array
    {
        $uuid = $record['uuid'] ?? null;
        $recordType = $record['record_type'] ?? null;
        $action = $record['action'] ?? 'create';
        $payload = $record['payload'] ?? [];

        if (!$uuid || !$recordType) {
            return [
                'uuid' => $uuid,
                'success' => false,
                'error' => 'Missing uuid or record_type',
            ];
        }

        $modelClass = $this->getModelClass($recordType);
        if (!$modelClass) {
            return [
                'uuid' => $uuid,
                'success' => false,
                'error' => 'Invalid record_type: ' . $recordType,
            ];
        }

        $existing = $modelClass::where('uuid', $uuid)->first();

        if ($existing) {
            return $this->handleExisting($existing, $action, $payload, $user, $recordType);
        }

        if ($recordType === 'individual' && isset($payload['nin_hash'])) {
            $duplicate = Individual::where('nin_hash', $payload['nin_hash'])->first();
            if ($duplicate) {
                return [
                    'uuid' => $uuid,
                    'success' => false,
                    'error' => 'NIN duplicate detected',
                    'conflict_uuid' => $duplicate->uuid,
                ];
            }
        }

        if ($recordType === 'household') {
            $payload['status'] = $payload['status'] ?? 'draft';
            $payload['submitted_by'] = $user->id;
            $payload['device_id'] = $deviceId;
        }

        $model = $modelClass::create(array_merge($payload, ['uuid' => $uuid]));

        $this->auditService->log('sync_create', $model, [], $payload, [
            'device_id' => $deviceId,
            'sync_uuid' => $uuid,
        ]);

        return [
            'uuid' => $uuid,
            'success' => true,
            'action' => 'created',
            'id' => $model->id,
        ];
    }

    protected function handleExisting($existing, string $action, array $payload, User $user, string $recordType): array
    {
        $uuid = $existing->uuid;

        if (in_array($existing->status, ['approved'])) {
            return [
                'uuid' => $uuid,
                'success' => false,
                'error' => 'Record is approved and cannot be modified',
                'status' => $existing->status,
            ];
        }

        if ($action === 'delete') {
            $oldValues = $existing->toArray();
            $existing->delete();

            $this->auditService->log('sync_delete', get_class($existing), $oldValues, [], [
                'sync_uuid' => $uuid,
            ]);

            return [
                'uuid' => $uuid,
                'success' => true,
                'action' => 'deleted',
            ];
        }

        if (in_array($existing->status, ['draft', 'synced'])) {
            $oldValues = $existing->toArray();

            if ($recordType === 'individual' && isset($payload['nin_hash'])) {
                $duplicate = Individual::where('nin_hash', $payload['nin_hash'])
                    ->where('uuid', '!=', $uuid)
                    ->first();
                if ($duplicate) {
                    return [
                        'uuid' => $uuid,
                        'success' => false,
                        'error' => 'NIN duplicate detected',
                        'conflict_uuid' => $duplicate->uuid,
                    ];
                }
            }

            $existing->update($payload);

            $this->auditService->log('sync_update', $existing, $oldValues, $payload, [
                'sync_uuid' => $uuid,
            ]);

            return [
                'uuid' => $uuid,
                'success' => true,
                'action' => 'updated',
                'id' => $existing->id,
            ];
        }

        if (in_array($existing->status, ['under_review', 'flagged', 'correction_required'])) {
            return [
                'uuid' => $uuid,
                'success' => false,
                'error' => 'Record is under review and cannot be synced',
                'status' => $existing->status,
            ];
        }

        if ($existing->status === 'rejected') {
            $oldValues = $existing->toArray();
            $existing->update(array_merge($payload, ['status' => 'draft']));

            $this->auditService->log('sync_resubmit', $existing, $oldValues, $payload, [
                'sync_uuid' => $uuid,
            ]);

            return [
                'uuid' => $uuid,
                'success' => true,
                'action' => 'resubmitted',
                'id' => $existing->id,
            ];
        }

        return [
            'uuid' => $uuid,
            'success' => false,
            'error' => 'Unknown status: ' . $existing->status,
        ];
    }

    public function download(int $userId): array
    {
        $user = User::find($userId);

        if (!$user) {
            return ['success' => false, 'records' => [], 'summary' => []];
        }

        $scopeClosure = (new LocationScope())->forUser($user);

        $households = Household::query()
            ->where(function ($query) use ($scopeClosure) {
                $query->where('status', 'correction_required')
                    ->orWhere('status', 'flagged');
            })
            ->when(true, $scopeClosure)
            ->get();

        $individuals = Individual::query()
            ->whereHas('household', function ($query) {
                $query->where('status', 'correction_required')
                    ->orWhere('status', 'flagged');
            })
            ->get();

        $records = $households->map(function ($household) {
            return [
                'uuid' => $household->uuid,
                'record_type' => 'household',
                'payload' => $household->toArray(),
                'status' => $household->status,
            ];
        })->merge(
            $individuals->map(function ($individual) {
                return [
                    'uuid' => $individual->uuid,
                    'record_type' => 'individual',
                    'payload' => $individual->toArray(),
                    'status' => $individual->status ?? 'synced',
                ];
            })
        );

        $summary = [
            'total_records' => $records->count(),
            'households' => $households->count(),
            'individuals' => $individuals->count(),
            'correction_required' => $households->where('status', 'correction_required')->count(),
            'flagged' => $households->where('status', 'flagged')->count(),
        ];

        return [
            'success' => true,
            'records' => $records->values()->all(),
            'summary' => $summary,
            'downloaded_at' => now()->toIso8601String(),
        ];
    }

    public function checkConflicts(array $uuids): array
    {
        $conflicts = [];

        foreach ($uuids as $uuid) {
            $household = Household::where('uuid', $uuid)->first();
            $individual = Individual::where('uuid', $uuid)->first();
            $voter = Voter::where('uuid', $uuid)->first();

            $existing = $household ?? $individual ?? $voter;

            if ($existing) {
                $conflicts[] = [
                    'uuid' => $uuid,
                    'exists' => true,
                    'record_type' => class_basename(get_class($existing)),
                    'status' => $existing->status ?? null,
                    'id' => $existing->getKey(),
                ];
            }
        }

        $uniqueUuids = array_unique($uuids);
        $duplicateUuids = array_diff_key($uuids, array_unique($uuids));

        return [
            'conflicts' => $conflicts,
            'duplicate_uuids' => array_values($duplicateUuids),
            'checked_at' => now()->toIso8601String(),
        ];
    }

    public function getSyncStatus(string $deviceId): array
    {
        $device = UserDevice::where('device_id', $deviceId)->first();

        if (!$device) {
            return [
                'device_id' => $deviceId,
                'exists' => false,
                'last_sync' => null,
                'records' => [],
            ];
        }

        $userId = $device->user_id;

        $pendingUploads = Household::where('submitted_by', $userId)
            ->where('device_id', $deviceId)
            ->whereNotIn('status', ['synced', 'approved', 'rejected'])
            ->count();

        $pendingDownloads = Household::where(function ($query) use ($userId) {
            $query->where('status', 'correction_required')
                ->orWhere('status', 'flagged');
        })
            ->count();

        $totalSynced = Household::where('submitted_by', $userId)
            ->where('device_id', $deviceId)
            ->where('status', 'synced')
            ->count();

        $totalApproved = Household::where('submitted_by', $userId)
            ->where('device_id', $deviceId)
            ->where('status', 'approved')
            ->count();

        return [
            'device_id' => $deviceId,
            'exists' => true,
            'last_sync' => $device->last_sync_at,
            'records' => [
                'pending_uploads' => $pendingUploads,
                'pending_downloads' => $pendingDownloads,
                'synced' => $totalSynced,
                'approved' => $totalApproved,
            ],
        ];
    }

    protected function getModelClass(string $recordType): ?string
    {
        $map = [
            'household' => Household::class,
            'individual' => Individual::class,
            'voter' => Voter::class,
        ];

        return $map[$recordType] ?? null;
    }

    protected function updateDeviceSyncStatus(string $deviceId, int $userId, array $results): void
    {
        UserDevice::updateOrCreate(
            ['device_id' => $deviceId],
            [
                'user_id' => $userId,
                'last_sync_at' => now(),
                'sync_count' => DB::raw('sync_count + 1'),
            ]
        );
    }
}
