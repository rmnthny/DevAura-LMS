<?php

namespace Database\Seeders;

use App\Support\Rbac;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        DB::transaction(function () use ($guard): void {
            foreach (Rbac::PERMISSIONS as $name) {
                Permission::findOrCreate($name, $guard);
            }

            foreach (Rbac::rolePermissions() as $name => $permissions) {
                $role = Role::findOrCreate($name, $guard);

                // Existing editable roles may have intentionally empty grants.
                if ($role->wasRecentlyCreated || $name === Rbac::SUPERADMIN) {
                    $role->syncPermissions($permissions);
                }
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
