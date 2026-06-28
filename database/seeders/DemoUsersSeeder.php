<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\UserLocationAssignment;
use App\Models\Region;
use App\Models\District;
use App\Models\County;
use App\Models\SubCounty;
use App\Models\Parish;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run()
    {
        $roles = Role::pluck('id', 'title');

        // Super Admin
        if (!User::where('email', 'superadmin@idv.gov.ug')->exists()) {
            $superAdmin = User::create([
                'name' => 'Super',
                'second_name' => 'Admin',
                'email' => 'superadmin@idv.gov.ug',
                'password' => Hash::make('password'),
                'username' => 'superadmin',
                'phonenumber' => '+256700000000',
                'status' => 1,
                'type' => 'admin',
            ]);
            if (isset($roles['Super Admin'])) {
                $superAdmin->roles()->attach($roles['Super Admin']);
            }
        }

        // National Admin
        if (!User::where('email', 'national@idv.gov.ug')->exists()) {
            $national = User::create([
                'name' => 'National',
                'second_name' => 'Admin',
                'email' => 'national@idv.gov.ug',
                'password' => Hash::make('password'),
                'username' => 'national',
                'phonenumber' => '+256700000001',
                'status' => 1,
                'type' => 'admin',
            ]);
            if (isset($roles['National Admin'])) {
                $national->roles()->attach($roles['National Admin']);
            }
        }

        // District Admin - Kampala
        if (!User::where('email', 'district@idv.gov.ug')->exists()) {
            $district = User::create([
                'name' => 'District',
                'second_name' => 'Admin',
                'email' => 'district@idv.gov.ug',
                'password' => Hash::make('password'),
                'username' => 'districtadmin',
                'phonenumber' => '+256700000002',
                'status' => 1,
                'type' => 'user',
            ]);
            if (isset($roles['District Admin'])) {
                $district->roles()->attach($roles['District Admin']);
            }
            $kampala = District::where('name', 'Kampala')->first();
            if ($kampala) {
                UserLocationAssignment::create([
                    'user_id' => $district->id,
                    'district_id' => $kampala->id,
                    'role_scope' => 'district',
                ]);
            }
        }

        // Sub-County Admin
        if (!User::where('email', 'subcounty@idv.gov.ug')->exists()) {
            $subCounty = User::create([
                'name' => 'Sub-County',
                'second_name' => 'Admin',
                'email' => 'subcounty@idv.gov.ug',
                'password' => Hash::make('password'),
                'username' => 'subcountyadmin',
                'phonenumber' => '+256700000003',
                'status' => 1,
                'type' => 'user',
            ]);
            if (isset($roles['Sub-County Admin'])) {
                $subCounty->roles()->attach($roles['Sub-County Admin']);
            }
            $sc = SubCounty::where('name', 'Kisenyi')->first();
            if ($sc) {
                UserLocationAssignment::create([
                    'user_id' => $subCounty->id,
                    'sub_county_id' => $sc->id,
                    'role_scope' => 'sub_county',
                ]);
            }
        }

        // Parish Supervisor
        if (!User::where('email', 'supervisor@idv.gov.ug')->exists()) {
            $supervisor = User::create([
                'name' => 'Parish',
                'second_name' => 'Supervisor',
                'email' => 'supervisor@idv.gov.ug',
                'password' => Hash::make('password'),
                'username' => 'supervisor',
                'phonenumber' => '+256700000004',
                'status' => 1,
                'type' => 'user',
            ]);
            if (isset($roles['Parish Supervisor'])) {
                $supervisor->roles()->attach($roles['Parish Supervisor']);
            }
            $parish = Parish::where('name', 'Kisenyi I')->first();
            if ($parish) {
                UserLocationAssignment::create([
                    'user_id' => $supervisor->id,
                    'parish_id' => $parish->id,
                    'role_scope' => 'parish',
                ]);
            }
        }

        // Village Enumerator
        if (!User::where('email', 'enumerator@idv.gov.ug')->exists()) {
            $enumerator = User::create([
                'name' => 'Village',
                'second_name' => 'Enumerator',
                'email' => 'enumerator@idv.gov.ug',
                'password' => Hash::make('password'),
                'username' => 'enumerator',
                'phonenumber' => '+256700000005',
                'status' => 1,
                'type' => 'user',
            ]);
            if (isset($roles['Village Enumerator'])) {
                $enumerator->roles()->attach($roles['Village Enumerator']);
            }
            $village = Village::where('name', 'Kisenyi Cell A')->first();
            if ($village) {
                UserLocationAssignment::create([
                    'user_id' => $enumerator->id,
                    'village_id' => $village->id,
                    'role_scope' => 'village',
                ]);
            }
        }

        // Viewer
        if (!User::where('email', 'viewer@idv.gov.ug')->exists()) {
            $viewer = User::create([
                'name' => 'Report',
                'second_name' => 'Viewer',
                'email' => 'viewer@idv.gov.ug',
                'password' => Hash::make('password'),
                'username' => 'viewer',
                'phonenumber' => '+256700000006',
                'status' => 1,
                'type' => 'user',
            ]);
            if (isset($roles['Viewer'])) {
                $viewer->roles()->attach($roles['Viewer']);
            }
        }
    }
}
