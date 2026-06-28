<?php

namespace App\Policies;

use App\Models\Individual;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IndividualPolicy
{
    use HandlesAuthorization;

    private array $manageRoles = [
        'Super Admin',
        'National Admin',
        'District Admin',
        'Sub-County Admin',
        'Parish Supervisor',
    ];

    private array $viewRoles = [
        'Super Admin',
        'National Admin',
        'District Admin',
        'Sub-County Admin',
        'Parish Supervisor',
        'Village Enumerator',
        'Viewer',
    ];

    public function viewAny(User $user): bool
    {
        return $user->is_admin || $user->roles()->whereIn('name', $this->viewRoles)->exists();
    }

    public function view(User $user, Individual $individual): bool
    {
        if ($user->is_admin || $user->roles()->whereIn('name', $this->viewRoles)->exists()) {
            return true;
        }

        if ($user->roles()->where('name', 'Village Enumerator')->exists()) {
            return $user->assignedVillages()
                ->where('villages.id', $individual->household->village_id)
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->is_admin || $user->roles()->whereIn('name', $this->manageRoles)->exists();
    }

    public function update(User $user, Individual $individual): bool
    {
        if ($user->is_admin || $user->roles()->whereIn('name', $this->manageRoles)->exists()) {
            return true;
        }

        if ($user->roles()->where('name', 'Village Enumerator')->exists()) {
            return $user->assignedVillages()
                ->where('villages.id', $individual->household->village_id)
                ->exists();
        }

        return false;
    }

    public function delete(User $user, Individual $individual): bool
    {
        if ($user->is_admin || $user->roles()->whereIn('name', $this->manageRoles)->exists()) {
            return true;
        }

        if ($user->roles()->where('name', 'Village Enumerator')->exists()) {
            return $user->assignedVillages()
                ->where('villages.id', $individual->household->village_id)
                ->exists();
        }

        return false;
    }
}
