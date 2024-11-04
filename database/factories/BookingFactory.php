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
            'status' => BookingStatus::cases()[array_rand(array_filter(BookingStatus::cases(), fn($case) => $case !== BookingStatus::ALL))]->value,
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
                ]
            );


                $booking->furnituresofa()->create([
                    'booking_id' => Booking::inRandomOrder()->first()->id,
                    'single_seater_sofa' => fake()->numberBetween(0, 100),
                    'twoseatersofa' => fake()->numberBetween(0, 100),
                    'threeseatersofa' => fake()->numberBetween(0, 100),
                    'fourseatersofa' => fake()->numberBetween(0, 100),
                    'fiveseatersofa' => fake()->numberBetween(0, 100),
                    'sixseatersofa' => fake()->numberBetween(0, 100),
                    'reclinersofa' => fake()->numberBetween(0, 100),
                    'sofa_cum_bed' => fake()->numberBetween(0, 100),
                    'l_shape_sofa' => fake()->numberBetween(0, 100),
                    'puffy' => fake()->numberBetween(0, 100),
                    'settee' => fake()->numberBetween(0, 100),
                ]);

                $booking->tab4()->create([
                    'booking_id' => Booking::inRandomOrder()->first()->id,
                    'full_address_from' => fake()->address(),
                    'size' => fake()->randomElements(['1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'],rand(1,5)),
                    'floor_from' => fake()->numberBetween(1, 50),
                    'lift_from' => fake()->randomElements([
                        'All item except all furniture',
                        'All item except 1 to 5 items',
                        'All item except 5 to 10 items',
                    ],rand(1,3)),
                    'distance_from' =>fake()->randomElements(['50MT', '100MT', '100MT+'],rand(1,3)),
                ]);

                $booking->tab5()->create([
                    'booking_id' => Booking::inRandomOrder()->first()->id,
                    'full_address_to' => fake()->address(),
                    'size' => fake()->randomElements(['1BHK', '2BHK', '3BHK', '4BHK', '4BHK+'],rand(1,5)),
                    'floor_to' => fake()->numberBetween(1, 50),
                    'lift_to' => fake()->randomElements([
                        'All item except all furniture',
                        'All item except 1 to 5 items',
                        'All item except 5 to 10 items',
                    ],rand(1,3)),
                    'distance_to' =>fake()->randomElements(['50MT', '100MT', '100MT+'],rand(1,3))

                ]);

                $booking->tab6()->create([
                    'booking_id' => Booking::inRandomOrder()->first()->id,
                    'special_items' => fake()->randomElement(['yes', 'no']),
                    'special_item_details' => fake()->randomElement(['yes']) === 'yes' ? fake()->text(20) : null,
                    'status' => fake()->randomElement([0, 1]),
                ]);

                $booking->tab7()->create([
                    'booking_id' => Booking::inRandomOrder()->first()->id,
                    'services' => fake()->randomElements([
                        'ac_remove_only',
                        'ac_fitting_only',
                        'ac_remove_fitting',
                        'tv_remove',
                        'tv_fitting',
                        'tv_remove_fitting',
                        'fan_remove',
                        'fan_fitting',
                        'fan_remove_fitting',
                        'geaser_remove',
                    ],rand(1,10)),
                    'amounts' => fake()->numberBetween(0,100),
                    'quantities' => fake()->numberBetween(0,100),
                    'notes' => fake()->text(20),
                    'status' => fake()->randomElement([0, 1]),
                ]);

        });
    }
}
