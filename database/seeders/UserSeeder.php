<?php

namespace Database\Seeders;

use App\Constants\Constants;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory()->count(10)->create();

        $user1 = new User();
        $user1->username = 'admin';
        $user1->name = 'admin';
        $user1->about = "This is little bit more about my self. I'm the admin of this website.";
        $user1->email = 'admin@gmail.com';
        $user1->password = Hash::make('admin123');
        $user1->email_verified_at = now();
        $user1->created_at = now();
        $user1->mobile_number = "8978678678";
        $user1->gst_number = "897";
        $user1->city = json_encode(["city name"]);
        $user1->city_number = json_encode(["678"]);
        $user1->save();
        $user1->assignRole(Constants::SUPERADMIN);
        $user1->file()->create(['name' => 'profile.jpg', 'path' => 'users/profile.png', 'type' => Constants::PROFILETYPE]);

        $user2 = new User();
        $user2->username = 'companyname';
        $user2->name = 'companyname';
        $user2->about = "This is little bit more about my self. I'm the admin of this website.";
        $user2->email = 'company@gmail.com';
        $user2->password = Hash::make('company123');
        $user2->email_verified_at = now();
        $user2->created_at = now();
        $user2->mobile_number = "8978678678";
        $user2->gst_number = "678";
        $user2->city = json_encode(["company city name"]);
        $user2->city_number = json_encode(["456"]);
        $user2->save();
        $user2->assignRole(Constants::COMPANY);
        $user2->file()->create(['name' => 'logo.png', 'path' => 'settings/logo.png', 'type' => Constants::PROFILETYPE]);
        $user2->file()->create(['name' => 'logo.png', 'path' => 'settings/stamp.png', 'type' => Constants::STAMP]);

        $company = $user2->company()->create([
            'name' => 'companyname',
            'owner_name' => 'ownername',
            'ph_no' => "23432",
            'email' => 'company@gmail.com',
            'address' => json_encode(["This is my company address"]),
            'address_number' => json_encode(["123"]),
            'tag_line' => 'transport company',
            'domain' => 'https://companyname.com',
        ]);

        $employee = $company->employee()->create([
            'username' => 'employeecompany',
            'name' => 'Company employee',
            'about' => 'This is about section testing for employee',
            'email' => 'employee@gmail.com',
            'password' => Hash::make('employee123'),
            'mobile_number' => "23873824",
            'gst_number'=>'609',
            'city'=>json_encode(["employe city name"]),
            'city_number'=>json_encode(["564"]),
        ]);
        $employee->file()->create(['name' => 'profile.jpg', 'path' => 'users/profile.png', 'type' => Constants::PROFILETYPE]);
    }
}
