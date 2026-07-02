<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Permissions
        |--------------------------------------------------------------------------
        */

        $permissions = [

            // Dashboard
            'dashboard.view',

            // Company
            'company.view',
            'company.create',
            'company.update',
            'company.delete',

            // Department
            'department.view',
            'department.create',
            'department.update',
            'department.delete',

            // Position
            'position.view',
            'position.create',
            'position.update',
            'position.delete',

            // Shift
            'shift.view',
            'shift.create',
            'shift.update',
            'shift.delete',

            // Employee
            'employee.view',
            'employee.create',
            'employee.update',
            'employee.delete',

            // Attendance
            'attendance.view',
            'attendance.create',
            'attendance.update',
            'attendance.delete',

            // Leave
            'leave.view',
            'leave.create',
            'leave.update',
            'leave.delete',

            // Report
            'report.view',
            'report.export',

            // Setting
            'setting.view',
            'setting.update',

        ];

        foreach ($permissions as $permission) {

            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $companyAdmin = Role::firstOrCreate([
            'name' => 'Company Admin',
            'guard_name' => 'web',
        ]);

        $hr = Role::firstOrCreate([
            'name' => 'HR',
            'guard_name' => 'web',
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'Manager',
            'guard_name' => 'web',
        ]);

        $employee = Role::firstOrCreate([
            'name' => 'Employee',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Assign Permission
        |--------------------------------------------------------------------------
        */

        // Super Admin
        $superAdmin->givePermissionTo(Permission::all());

        // Company Admin
        $companyAdmin->givePermissionTo([
            'dashboard.view',

            'company.view',
            'company.update',

            'department.view',
            'department.create',
            'department.update',
            'department.delete',

            'position.view',
            'position.create',
            'position.update',
            'position.delete',

            'shift.view',
            'shift.create',
            'shift.update',
            'shift.delete',

            'employee.view',
            'employee.create',
            'employee.update',

            'attendance.view',

            'report.view',
        ]);

        // HR
        $hr->givePermissionTo([
            'dashboard.view',

            'department.view',

            'position.view',

            'shift.view',

            'employee.view',
            'employee.create',
            'employee.update',

            'attendance.view',

            'leave.view',
            'leave.update',
        ]);

        // Manager
        $manager->givePermissionTo([
            'dashboard.view',

            'employee.view',

            'attendance.view',

            'leave.view',

            'report.view',
        ]);

        // Employee
        $employee->givePermissionTo([
            'dashboard.view',

            'attendance.view',

            'leave.view',
            'leave.create',
        ]);
    }
}