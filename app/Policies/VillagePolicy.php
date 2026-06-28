<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class VillagePolicy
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

    public function view(User $user, Village $village): bool
    {
        return $user->is_admin || $user->roles()->whereIn('name', $this->viewRoles)->exists();
    }

    public function create(User $user): bool
    {
        return $user->is_admin || $user->roles()->whereIn('name', $this->manageRoles)->exists();
    }

    public function update(User $user, Village $village): bool
    {
        return $user->is_admin || $user->roles()->whereIn('name', $this->manageRoles)->exists();
    }

    public function delete(User $user, Village $village): bool
    {
        return $user->is_admin || $user->roles()->whereIn('name', $this->manageRoles)->exists();
    }
}
