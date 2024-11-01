<?php

namespace Database\Factories;

use App\Helper\BookingStatus;
use App\Models\Booking;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'company_id' => Company::inRandomOrder()->first()->id,
            'name' => fake()->name,
            'email' => fake()->unique()->safeEmail,
            'mobile_number' => fake()->phoneNumber,
            'whatsaap' => fake()->domainName,
            'service_type' => fake()->randomElements(['House', 'Office', 'Car', 'Bike', 'Storage'], rand(1, 5)),
            'from' => fake()->text(20),
            'to' => fake()->text(20),
            'reminder_date' => fake()->dateTimeBetween('now', '+1 year'),
            'reminder_note' => fake()->sentence,
            'status' => BookingStatus::cases()[array_rand(BookingStatus::cases())]->value,
            'stage' => fake()->randomElement([0, 1]),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Booking $booking) {
            $booking->tab2()->create(
                [
                    'booking_id' => Booking::inRandomOrder()->first()->id,
                    'moving_date' => fake()->date(),
                    'visit_date' => fake()->date(),
                    'time' => fake()->randomElement(['morning', 'afternoon', 'evening']),
                    'flexible_date' => fake()->boolean(),
                    'one_day_advance' => fake()->boolean(),
                    'shift_in_2_days' => fake()->boolean(),
                    'status' => fake()->randomElement([0, 1]),
                ]);

        });
    }
}
