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
            'view users',
            'create users',
            'edit users',
            'delete users',
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'view trainings',
            'create trainings',
            'edit trainings',
            'delete trainings',
            'view sessions',
            'create sessions',
            'edit sessions',
            'delete sessions',
            'view enrollments',
            'create enrollments',
            'edit enrollments',
            'delete enrollments',
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',
            'publish training',
            'view dashboard',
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
        $admin->syncPermissions($permissions);
        $trainer->syncPermissions([
            'view dashboard',
        ]);
        $participant->syncPermissions([]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('Password123!'),
            ]
        );

        if (! $adminUser->email_verified_at) {
            $adminUser->forceFill(['email_verified_at' => now()])->save();
        }

        if (! $adminUser->hasRole('Super Admin')) {
            $adminUser->assignRole($superAdmin);
        }
    }
}
