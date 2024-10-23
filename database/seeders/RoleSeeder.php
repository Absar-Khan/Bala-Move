<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()['cache']->forget('spatie.permission.cache');


        $admin = Role::create(['name' => 'admin', 'title' => 'Admin']);

        $permissions = Permission::all();
        $admin->syncPermissions($permissions);

        $company = Role::create(['name' => 'company', 'title' => 'Company']);

        $employeePermissions = Permission::whereIn('name', [
            'all_employees',
            'add_employee',
            'edit_employee',
            'delete_employee',
            'view_employee',
            'all_bookings',
            'view_booking',
            'edit_booking',
            'delete_booking',
            'add_booking',
            'onsite_create',
        ])->get();
        $company->syncPermissions($employeePermissions);

        $employee = Role::create(['name' => 'employee', 'title' => 'Employee']);
    }
}
