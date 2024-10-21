<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting = new Setting();

        $setting->name = "Bala Move";
        $setting->url = "https://alright.local/web/bala-move-new/public";
        $setting->email = "admin@gmail.com";

        $setting->smtp_host = "sandbox.smtp.mailtrap.io";
        $setting->smtp_port = "2525";
        $setting->smtp_username = "530396e61b5583";
        $setting->smtp_password = "a9df9d96ce69a1";
        $setting->smtp_email = "admin@gmail.com";
        $setting->smtp_sender_name = config('app.name');

        $setting->save();
        $setting->file()->create(['name' => 'logo.png', 'path' => 'settings/logo.png', 'type' => 'logo']);
    }
}
