<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class SpatieRolesSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            'Super Admin',
            'National Admin',
            'District Admin',
            'Sub-County Admin',
            'Parish Supervisor',
            'Village Enumerator',
            'Viewer',
        ];

        foreach ($roles as $roleName) {
            \DB::table('spatie_roles')->updateOrInsert(
                ['name' => $roleName, 'guard_name' => 'web'],
                ['title' => $roleName, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Also ensure legacy roles exist
        $legacyRoles = ['Super Admin', 'National Admin', 'District Admin', 'Sub-County Admin', 'Parish Supervisor', 'Village Enumerator', 'Viewer', 'Admin', 'User'];
        foreach ($legacyRoles as $roleName) {
            Role::updateOrCreate(
                ['title' => $roleName],
                ['title' => $roleName]
            );
        }
    }
}
