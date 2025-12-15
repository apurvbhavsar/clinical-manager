<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $clinicianRole = Role::firstOrCreate(['name' => 'clinician']);

        // Create permissions
        $permissions = [
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view appointments',
            'create appointments',
            'edit appointments',
            'delete appointments',
            'view all appointments',
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to admin (all permissions)
        $adminRole->syncPermissions(Permission::all());

        // Assign permissions to clinician (limited permissions)
        $clinicianRole->syncPermissions([
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view appointments',
            'create appointments',
            'edit appointments',
            'delete appointments',
            'view dashboard',
        ]);

        // Create default admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@clinic.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Create default clinician user
        $clinician = User::firstOrCreate(
            ['email' => 'clinician@clinic.com'],
            [
                'name' => 'Dr. John Smith',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $clinician->assignRole('clinician');

        $this->command->info('Roles and permissions seeded successfully!');
        $this->command->info('Admin: admin@clinic.com / password');
        $this->command->info('Clinician: clinician@clinic.com / password');
    }
}
