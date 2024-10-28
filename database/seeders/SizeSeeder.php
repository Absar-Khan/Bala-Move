<?php

namespace Database\Seeders;

use App\Models\HouseSize;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        HouseSize::create([
            'size'    => '1BHK',
        ]);
        HouseSize::create([
            'size'    => '2BHK',
        ]);
        HouseSize::create([
            'size'    => '3BHK',
        ]);
        HouseSize::create([
            'size'    => '4BHK',
        ]);
        HouseSize::create([
            'size'    => '4BHK+',
        ]);
    }
}
