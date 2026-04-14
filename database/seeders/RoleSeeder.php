<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // ROLE (aman dari duplikat)
        $dosenRole = Role::firstOrCreate([
            'name' => 'dosen',
            'guard_name' => 'web'
        ]);

        $mahasiswaRole = Role::firstOrCreate([
            'name' => 'mahasiswa',
            'guard_name' => 'web'
        ]);

        // PERMISSIONS
        $permissions = [
            'view-users',
            'create-users',
            'update-users',
            'delete-users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // kasih permission ke dosen
        $dosenRole->syncPermissions($permissions);
    }
}