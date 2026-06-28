<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserLocationAssignment;
use Closure;

class LocationScope
{
    public const ROLE_VILLAGE_ENUMERATOR = 'village_enumerator';
    public const ROLE_PARISH_SUPERVISOR = 'parish_supervisor';
    public const ROLE_SUB_COUNTY_ADMIN = 'sub_county_admin';
    public const ROLE_DISTRICT_ADMIN = 'district_admin';
    public const ROLE_NATIONAL_ADMIN = 'national_admin';
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_VIEWER = 'viewer';

    public function forUser(User $user): Closure
    {
        $assignment = UserLocationAssignment::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$assignment) {
            return function ($query) {
                // No assignment = no results for scoped roles
            };
        }

        $primaryRole = $user->roles->first();

        if (!$primaryRole) {
            return function ($query) {
            };
        }

        $roleName = $primaryRole->name;

        switch ($roleName) {
            case self::ROLE_VILLAGE_ENUMERATOR:
                return function ($query) use ($assignment) {
                    $query->where('village_id', $assignment->village_id);
                };

            case self::ROLE_PARISH_SUPERVISOR:
                return function ($query) use ($assignment) {
                    $query->where('parish_id', $assignment->parish_id);
                };

            case self::ROLE_SUB_COUNTY_ADMIN:
                return function ($query) use ($assignment) {
                    $query->where('sub_county_id', $assignment->sub_county_id);
                };

            case self::ROLE_DISTRICT_ADMIN:
                return function ($query) use ($assignment) {
                    $query->where('district_id', $assignment->district_id);
                };

            case self::ROLE_NATIONAL_ADMIN:
            case self::ROLE_SUPER_ADMIN:
            case self::ROLE_VIEWER:
                return function ($query) {
                    // No filter applied
                };

            default:
                return function ($query) {
                };
        }
    }

    public function getScopeDescription(User $user): array
    {
        $assignment = UserLocationAssignment::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        $primaryRole = $user->roles->first();

        if (!$assignment || !$primaryRole) {
            return [
                'level' => 'none',
                'description' => 'No active location assignment',
            ];
        }

        return [
            'level' => $primaryRole->name,
            'description' => $this->buildDescription($primaryRole->name, $assignment),
            'assignment' => [
                'district_id' => $assignment->district_id,
                'sub_county_id' => $assignment->sub_county_id,
                'parish_id' => $assignment->parish_id,
                'village_id' => $assignment->village_id,
            ],
        ];
    }

    protected function buildDescription(string $roleName, UserLocationAssignment $assignment): string
    {
        switch ($roleName) {
            case self::ROLE_VILLAGE_ENUMERATOR:
                return 'Scoped to Village ID: ' . $assignment->village_id;
            case self::ROLE_PARISH_SUPERVISOR:
                return 'Scoped to Parish ID: ' . $assignment->parish_id;
            case self::ROLE_SUB_COUNTY_ADMIN:
                return 'Scoped to Sub-County ID: ' . $assignment->sub_county_id;
            case self::ROLE_DISTRICT_ADMIN:
                return 'Scoped to District ID: ' . $assignment->district_id;
            case self::ROLE_NATIONAL_ADMIN:
                return 'National scope - no location filter';
            case self::ROLE_SUPER_ADMIN:
                return 'Super Admin scope - no location filter';
            case self::ROLE_VIEWER:
                return 'Viewer scope - no location filter';
            default:
                return 'Unknown role scope';
        }
    }
}
