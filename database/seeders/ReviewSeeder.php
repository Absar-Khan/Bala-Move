<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Reviews;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $review = new Reviews();
            $review->user_id = User::inRandomOrder()->first()->id;
            $review->booking_id = Booking::inRandomOrder()->first()->id;
            $review->star = rand(1, 5);
            $review->message = "This is a sample review message.";
            $review->save();
        }
    }
}
