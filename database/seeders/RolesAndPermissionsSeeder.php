<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Seed roles, permissions, and a default admin user.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage users',
            'manage categories',
            'manage trainings',
            'manage sessions',
            'manage enrollments',
            'publish training',
            'view dashboard',
            'manage blog',
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $trainer = Role::firstOrCreate(['name' => 'Formateur']);
        $participant = Role::firstOrCreate(['name' => 'Participant']);

        $superAdmin->syncPermissions($permissions);
        $admin->syncPermissions([
            'manage users',
            'manage categories',
            'manage trainings',
            'manage sessions',
            'manage enrollments',
            'publish training',
            'view dashboard',
            'manage blog',
            'view reports',
        ]);
        $trainer->syncPermissions([
            'view dashboard',
        ]);
        $participant->syncPermissions([]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Password123!'),
            ]
        );

        if (! $adminUser->hasRole('Super Admin')) {
            $adminUser->assignRole($superAdmin);
        }
    }
}
