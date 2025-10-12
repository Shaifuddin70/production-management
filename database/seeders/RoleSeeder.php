<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * RoleSeeder
 * 
 * This seeder creates roles and permissions for the production management system.
 * It's similar to a plain PHP script that would insert data into the database,
 * but Laravel provides built-in features like database seeding,
 * model factories, and relationship management.
 * 
 * Key Laravel features used:
 * - Database seeding for initial data
 * - Spatie Permission package for role management
 * - Permission creation and assignment
 * - Role creation and assignment
 */
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * In vanilla PHP, you'd manually insert data into the database.
     * Laravel's seeding system handles this automatically with
     * built-in methods and relationship management.
     * 
     * @return void
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage user roles',
            
            // Ticket permissions
            'view tickets',
            'create tickets',
            'edit tickets',
            'delete tickets',
            'assign tickets',
            'change ticket status',
            'comment on tickets',
            'attach files to tickets',
            
            // Work log permissions
            'view work logs',
            'create work logs',
            'edit work logs',
            'delete work logs',
            'approve work logs',
            'reject work logs',
            
            // Site permissions
            'view sites',
            'create sites',
            'edit sites',
            'delete sites',
            'manage sites',
            
            // Company permissions
            'view companies',
            'create companies',
            'edit companies',
            'delete companies',
            'manage companies',
            
            // System permissions
            'view statistics',
            'manage system settings',
            'view audit logs',
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $roles = [
            'Admin' => [
                'view users', 'create users', 'edit users', 'delete users', 'manage user roles',
                'view tickets', 'create tickets', 'edit tickets', 'delete tickets', 'assign tickets', 'change ticket status', 'comment on tickets', 'attach files to tickets',
                'view work logs', 'create work logs', 'edit work logs', 'delete work logs', 'approve work logs', 'reject work logs',
                'view sites', 'create sites', 'edit sites', 'delete sites', 'manage sites',
                'view companies', 'create companies', 'edit companies', 'delete companies', 'manage companies',
                'view statistics', 'manage system settings', 'view audit logs',
            ],
            'Account Manager' => [
                'view users', 'create users', 'edit users',
                'view tickets', 'create tickets', 'edit tickets', 'assign tickets', 'change ticket status', 'comment on tickets', 'attach files to tickets',
                'view work logs', 'create work logs', 'edit work logs', 'approve work logs', 'reject work logs',
                'view sites', 'create sites', 'edit sites', 'manage sites',
                'view companies', 'create companies', 'edit companies', 'manage companies',
                'view statistics',
            ],
            'Developer' => [
                'view tickets', 'create tickets', 'edit tickets', 'comment on tickets', 'attach files to tickets',
                'view work logs', 'create work logs', 'edit work logs',
                'view sites',
                'view companies',
            ],
            'Support' => [
                'view tickets', 'create tickets', 'edit tickets', 'comment on tickets', 'attach files to tickets',
                'view work logs', 'create work logs', 'edit work logs',
                'view sites',
                'view companies',
            ],
            'Client' => [
                'view tickets', 'create tickets', 'comment on tickets', 'attach files to tickets',
                'view work logs',
                'view sites',
                'view companies',
            ],
        ];

        // Create roles and assign permissions
        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }

        $this->command->info('Roles and permissions created successfully!');
    }
}