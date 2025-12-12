<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $superAdmin = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $manager = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $staff = Role::create(['name' => 'Staff', 'guard_name' => 'web']);
        $finance = Role::create(['name' => 'Finance', 'guard_name' => 'web']);

        // Define all permissions for sidebar and operations
        $permissions = [
            // Users
            'view-users', 'create-user', 'edit-user', 'delete-user',
            // Customers
            'view-customers', 'create-customer', 'edit-customer', 'delete-customer',
            // Projects
            'view-projects', 'create-project', 'edit-project', 'delete-project',
            // Tasks
            'view-tasks', 'create-task', 'edit-task', 'delete-task',
            // Orders
            'view-orders', 'create-order', 'edit-order', 'delete-order',
            // Finances
            'view-finances', 'create-finance', 'edit-finance', 'delete-finance',
            // Reports
            'view-reports',
        ];

        // Create all permissions
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Super Admin - All permissions
        $superAdmin->syncPermissions(Permission::all());

        // Manager
        // Can CRU Orders (no delete), CRUD Projects, CRUD Tasks, view Reports
        $manager->syncPermissions([
            'view-orders', 'create-order', 'edit-order',
            'view-projects', 'create-project', 'edit-project', 'delete-project',
            'view-tasks', 'create-task', 'edit-task', 'delete-task',
            'view-reports',
        ]);

        // Staff
        // Can RU Projects (only assigned), CRUD Tasks
        $staff->syncPermissions([
            'view-projects', 'edit-project',
            'view-tasks', 'create-task', 'edit-task', 'delete-task',
        ]);

        // Finance
        // Can CRUD Finances, RU Orders (no delete), view Projects, view Reports
        $finance->syncPermissions([
            'view-finances', 'create-finance', 'edit-finance', 'delete-finance',
            'view-orders', 'edit-order',
            'view-projects',
            'view-reports',
        ]);
    }
}
