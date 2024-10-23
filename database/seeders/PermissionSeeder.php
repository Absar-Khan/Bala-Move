<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create(['name' => 'all_companies', 'title' => 'All Companies']);
        Permission::create(['name' => 'add_company', 'title' => 'New Company']);
        Permission::create(['name' => 'edit_company', 'title' => 'Edit Company']);
        Permission::create(['name' => 'delete_company', 'title' => 'Delete Company']);
        Permission::create(['name' => 'view_company', 'title' => 'View Company Detail']);

        Permission::create(['name' => 'all_employees', 'title' => 'All Employees']);
        Permission::create(['name' => 'add_employee', 'title' => 'New Employee']);
        Permission::create(['name' => 'edit_employee', 'title' => 'Edit Employee']);
        Permission::create(['name' => 'delete_employee', 'title' => 'Delete Employee']);
        Permission::create(['name' => 'view_employee', 'title' => 'View Employee Detail']);

        Permission::create(['name' => 'all_bookings', 'title' => 'All Bookings']);
        Permission::create(['name' => 'add_booking', 'title' => 'Add Booking']);
        Permission::create(['name' => 'view_booking', 'title' => 'View Booking']);
        Permission::create(['name' => 'edit_booking', 'title' => 'Edit Booking']);
        Permission::create(['name' => 'delete_booking', 'title' => 'Delete Booking']);
        Permission::create(['name' => 'onsite_create', 'title' => 'Create Onsite Visit']);

        Permission::create(['name' => 'roles', 'title' => 'All Role']);
        Permission::create(['name' => 'add_role', 'title' => 'New Role']);
        Permission::create(['name' => 'assgin_permission', 'title' => 'Assign Permission']);

        Permission::create(['name' => 'site_setting', 'title' => 'Site Settings']);
    }
}
